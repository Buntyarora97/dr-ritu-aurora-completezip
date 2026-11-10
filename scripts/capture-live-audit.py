#!/usr/bin/env python3
"""Capture public live pages and non-destructive browser interaction evidence."""
import asyncio
import json
import os
import sys
from pathlib import Path
from playwright.async_api import async_playwright
from PIL import Image

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "generated-artifacts/live-audit"
BROWSER = "/nix/store/ciw2j5n282w2f0r1p2fj0wmf7zyhgb5a-playwright-browsers-1.64.1-with-cjk/chromium-1248/chrome-linux/chrome"
UA = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36"


async def capture():
    audit = json.loads((OUT / "audit.json").read_text())
    evidence_file = OUT / "browser-evidence.json"
    retry = "--retry" in sys.argv
    evidence = json.loads(evidence_file.read_text()) if retry and evidence_file.exists() else {}
    async with async_playwright() as p:
        browser = await p.chromium.launch(executable_path=BROWSER, headless=True,
                                           args=["--no-sandbox"])
        context = await browser.new_context(user_agent=UA, viewport={"width": 1440, "height": 1000})
        page = await context.new_page()
        await page.goto(audit["base"], wait_until="domcontentloaded", timeout=60000)
        try:
            await page.wait_for_function("document.querySelector('h1') !== null", timeout=25000)
        except Exception:
            pass
        for i, (route, live) in enumerate(audit["live"].items(), 1):
            if retry and route in evidence and not evidence[route].get("error"):
                continue
            row = {"route": route}
            errors = []
            handler = lambda error: errors.append(str(error))
            page.on("pageerror", handler)
            try:
                await page.set_viewport_size({"width": 1440, "height": 1000})
                r = await page.goto(audit["base"] + route, wait_until="domcontentloaded", timeout=60000)
                await page.wait_for_function("document.querySelector('h1') !== null", timeout=20000)
                await page.wait_for_timeout(800)
                await page.evaluate("""async () => {
                  for (const img of document.images) img.loading='eager';
                  await Promise.all(Array.from(document.images).map(img =>
                    img.complete ? Promise.resolve() : new Promise(r => {
                      img.onload=r; img.onerror=r; setTimeout(r,2500);
                    })));
                }""")
                row["http"] = r.status
                row["desktopOverflow"] = await page.evaluate(
                    "document.documentElement.scrollWidth > innerWidth + 2")
                row["brokenImages"] = await page.locator("main img").evaluate_all(
                    "(imgs) => imgs.filter(i=>!i.complete || !i.naturalWidth).map(i=>i.src)")
                row["desktop"] = f"desktop-{i:02d}.jpg"
                row["fullPage"] = f"full-{i:02d}.jpg"
                await page.screenshot(path=str(OUT / row["desktop"]), type="jpeg", quality=75)
                await page.screenshot(path=str(OUT / row["fullPage"]), type="jpeg", quality=65, full_page=True)
                # Keep full-page evidence a manageable file without truncating it.
                with Image.open(OUT / row["fullPage"]) as img:
                    if img.width > 1000:
                        img.resize((1000, round(img.height * 1000 / img.width))).save(
                            OUT / row["fullPage"], quality=65)
                await page.set_viewport_size({"width": 390, "height": 1000})
                await page.wait_for_timeout(250)
                row["mobileOverflow"] = await page.evaluate(
                    "document.documentElement.scrollWidth > innerWidth + 2")
                row["mobile"] = f"mobile-{i:02d}.jpg"
                await page.screenshot(path=str(OUT / row["mobile"]), type="jpeg", quality=70)
                if route == "/":
                    toggle = page.locator(".site-header .nav-toggle")
                    await toggle.click()
                    row["mobileMenuOpens"] = await page.locator("#site-navigation").is_visible()
                    row["mobileMenuOverflow"] = await page.evaluate(
                        "document.documentElement.scrollWidth > innerWidth + 2")
                    await page.screenshot(path=str(OUT / "mobile-menu-open.jpg"), type="jpeg", quality=75)
                    await page.keyboard.press("Escape")
                    row["mobileMenuCloses"] = not await page.locator("#site-navigation").is_visible()
                    summary = page.locator(".home-source-faq summary").first
                    await summary.click()
                    row["faqOpens"] = await page.locator(".home-source-faq details").first.get_attribute("open") is not None
                    row["faqAnswerVisible"] = await page.locator(".home-source-faq .faq-a").first.is_visible()
                    await page.screenshot(path=str(OUT / "faq-open-mobile.jpg"), type="jpeg", quality=75)
                    await page.set_viewport_size({"width": 1440, "height": 1000})
                    carousel = page.locator("[data-home-carousel]").first
                    await carousel.scroll_into_view_if_needed()
                    await page.mouse.move(0, 0)
                    before = await carousel.evaluate("(el)=>el.scrollLeft")
                    await page.wait_for_timeout(5700)
                    after = await carousel.evaluate("(el)=>el.scrollLeft")
                    row["carouselAutoAdvances"] = abs(before - after) > 5
                    pause = page.locator("[data-carousel-toggle]").first
                    await pause.click()
                    row["carouselPausePressed"] = await pause.get_attribute("aria-pressed") == "true"
                row["jsErrors"] = errors
            except Exception as exc:
                row["error"] = str(exc)[:600]
            page.remove_listener("pageerror", handler)
            evidence[route] = row
            (OUT / "browser-evidence.json").write_text(json.dumps(evidence, indent=2))
            print(f"{i}/{len(audit['live'])}: {route} {'OK' if 'error' not in row else row['error'][:80]}", flush=True)
        await browser.close()


if __name__ == "__main__":
    os.environ["PLAYWRIGHT_NODEJS_PATH"] = os.popen("command -v node").read().strip()
    asyncio.run(capture())
