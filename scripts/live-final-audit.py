#!/usr/bin/env python3
"""Read-only live/document audit. Never edits production or approves content."""
from pathlib import Path
from concurrent.futures import ThreadPoolExecutor
from urllib.parse import urljoin, urlparse
from datetime import datetime
from zoneinfo import ZoneInfo
import hashlib
import json
import re
import unicodedata
import requests
from bs4 import BeautifulSoup
from docx import Document
from docx.table import Table
from openpyxl import load_workbook

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "generated-artifacts/live-audit"
OUT.mkdir(parents=True, exist_ok=True)
BASE = "https://drrituaurora.com"
DOC = ROOT / "attached_assets/DrRituAurora_Website_Content_Developer_Document_1794082336690.docx"
XLS = ROOT / "attached_assets/SEO_Blueprint_Dr_Ritu_Aurora_1793788249876.xlsx"


def norm(value):
    value = unicodedata.normalize("NFKC", str(value)).lower()
    value = re.sub(r"\((?:https?://|tel:|mailto:|/)[^)]*\)", "", value)
    value = value.replace("&#039;", "'")
    return " ".join(re.sub(r"[^\w]+", " ", value).split())


def doc_pages():
    result = []
    page = None
    content = False
    for block in Document(DOC).iter_inner_content():
        if isinstance(block, Table):
            rows = [[c.text.strip() for c in r.cells] for r in block.rows]
            if page is not None:
                if not content:
                    page["fields"].update({r[0]: r[1] for r in rows if len(r) >= 2})
                else:
                    page["blocks"].extend(
                        {"kind": "table cell", "text": c}
                        for row in rows for c in row if c
                    )
            continue
        text = block.text.strip()
        match = re.fullmatch(r"Page (\d+):\s*(/\S*)", text)
        if match:
            page = {"number": int(match[1]), "route": match[2],
                    "fields": {}, "blocks": []}
            result.append(page)
            content = False
        elif page is not None and text == "Page content (copy-paste)":
            content = True
        elif page is not None and text.startswith("Part 4."):
            page = None
            content = False
        elif content and page is not None and text:
            h = re.match(r"^\[H([123])\]\s*(.*)", text)
            page["blocks"].append({
                "kind": f"H{h[1]}" if h else "paragraph",
                "text": h[2] if h else text,
            })
    return result


def clean_meta(text):
    return re.sub(r"\n\(\d+ characters.*", "", text).strip()


def fetch(route):
    url = route if route.startswith("http") else BASE + route
    try:
        r = requests.get(url, timeout=45)
        body = r.text
        soup = BeautifulSoup(body, "html.parser")
        title = soup.title.get_text(" ", strip=True) if soup.title else ""
        main = soup.find("main") or soup.body or soup
        rendered_blocks = [t.get_text(" ", strip=True) for t in main.select("h1,h2,h3,p,li,td,summary")]
        for tag in main.select("script,style"):
            tag.decompose()
        get_meta = lambda name: next(
            (t.get("content", "") for t in soup.find_all("meta")
             if t.get("name", "").lower() == name), "")
        canonical = soup.find("link", rel="canonical")
        schemas, invalid = [], 0
        # Parse a fresh soup: main script removal must not erase schema.
        original = BeautifulSoup(body, "html.parser")
        def types(obj):
            if isinstance(obj, dict):
                t = obj.get("@type", [])
                schemas.extend(t if isinstance(t, list) else [t])
                for v in obj.values():
                    types(v)
            elif isinstance(obj, list):
                for v in obj:
                    types(v)
        for script in original.select('script[type="application/ld+json"]'):
            try:
                types(json.loads(script.get_text()))
            except (ValueError, TypeError):
                invalid += 1
        return {
            "route": route, "url": url, "finalUrl": r.url, "http": r.status_code,
            "title": title, "description": get_meta("description"),
            "keywords": get_meta("keywords"), "robots": get_meta("robots"),
            "canonical": canonical.get("href", "") if canonical else "",
            "h1": [h.get_text(" ", strip=True) for h in main.select("h1")],
            "headings": [h.get_text(" ", strip=True) for h in main.select("h2,h3")],
            "text": main.get_text(" ", strip=True),
            "renderedBlocks": rendered_blocks,
            "links": [{"text": a.get_text(" ", strip=True), "url": urljoin(r.url, a["href"])}
                      for a in main.select("a[href]")],
            "images": [{"src": urljoin(r.url, t.get("src", "")),
                        "alt": t.get("alt"), "hasAlt": t.has_attr("alt")}
                       for t in main.select("img")],
            "assets": sorted({urljoin(r.url, t.get("src") or t.get("href", ""))
                              for t in original.select("img[src],script[src],link[rel=stylesheet]")}),
            "schemaTypes": sorted(set(schemas)), "invalidSchema": invalid,
            "sha256": hashlib.sha256(r.content).hexdigest(),
            "html": body,
        }
    except Exception as exc:
        return {"route": route, "http": 0, "error": str(exc), "text": "",
                "h1": [], "title": "", "description": "", "keywords": "",
                "headings": [], "links": [], "images": [], "assets": [],
                "schemaTypes": [], "invalidSchema": 0, "robots": "", "canonical": ""}


def main():
    docs = doc_pages()
    workbook = load_workbook(XLS, read_only=True, data_only=True)
    excel = []
    for r in workbook["5 Page Specs"].iter_rows(min_row=5, values_only=True):
        if len(r) > 11 and isinstance(r[2], str) and r[2].startswith("/"):
            excel.append({
                "number": r[0], "route": r[2], "primaryKeyword": r[5],
                "secondaryKeywords": r[6], "title": r[7], "description": r[9],
                "h1": r[11], "outline": r[12], "schema": r[13],
                "interlinks": r[14], "externalLinks": r[15], "words": r[16],
            })
    for r in workbook["6 Guides"].iter_rows(min_row=5, values_only=True):
        if len(r) > 7 and isinstance(r[1], str) and r[1].startswith("/"):
            excel.append({
                "number": r[0], "sheet": "6 Guides", "route": r[1],
                "primaryKeyword": r[3], "secondaryKeywords": "",
                "title": r[5], "description": r[7], "h1": r[4],
                "outline": "", "schema": "", "interlinks": r[9],
                "externalLinks": r[10], "words": r[12],
            })
    current = {p["route"]: p for p in json.loads(
        (ROOT / "app/data/docx-site-content.json").read_text())["pages"]}
    routes = list(dict.fromkeys([p["route"] for p in docs] + [p["route"] for p in excel]))
    with ThreadPoolExecutor(max_workers=5) as pool:
        live = {p["route"]: p for p in pool.map(fetch, routes)}
    for i, (route, p) in enumerate(live.items()):
        (OUT / f"page-{i+1:02d}.html").write_text(p.pop("html", ""))
        p["htmlFile"] = f"page-{i+1:02d}.html"
    for doc in docs:
        p = live[doc["route"]]
        text = norm(p["text"])
        for block in doc["blocks"]:
            block["present"] = norm(block["text"]) in text
            if block["text"].startswith("Last updated:"):
                block["kind"] = "update-date label"
                block["dateVisible"] = "7 november 2026" in text
            if "अरोड़ा" in block["text"] and not block["present"]:
                block["spellingCorrectionMatch"] = norm(block["text"].replace("अरोड़ा", "ऑरोरा")) in text
            block["intentionalRemoval"] = (
                doc["route"] == "/" and (
                    block["text"] == "Dr. Ritu Aurora or Dr. Ritu Arora?"
                    or block["text"].startswith("This website is about Dr. Ritu Aurora (A-U-R-O-R-A)")
                )
            )
        fields = doc["fields"]
        doc["metadata"] = {}
        for key, field in [("title", "Meta title"), ("description", "Meta description"), ("h1", "H1")]:
            expected = clean_meta(fields.get(field, ""))
            actual = p["h1"][0] if key == "h1" and p["h1"] else p.get(key, "")
            doc["metadata"][key] = {"expected": expected, "actual": actual,
                                      "match": norm(expected) == norm(actual)}
        doc["unmatched"] = [b for b in doc["blocks"] if not b["present"] and not b["intentionalRemoval"]]
        derived = current.get(doc["route"], {})
        doc["currentCopyBlocks"] = []
        for node in derived.get("nodes", []):
            texts = [node["text"]] if "text" in node else [
                str(c) for row in node.get("rows", []) for c in row]
            doc["currentCopyBlocks"].extend(
                {"text": t, "present": norm(t) in text} for t in texts if t
            )
        doc["links"] = []
        for link in derived.get("internalLinksOut", []):
            target = urljoin(BASE, link["url"]).rstrip("/") or BASE
            matching = [l for l in p["links"] if l["url"].rstrip("/") == target]
            doc["links"].append({**link, "targetPresent": bool(matching),
                                 "exactAnchor": any(norm(l["text"]) == norm(link["label"]) for l in matching)})
        doc["keywordChecks"] = [
            {"keyword": kw.strip(), "inBody": norm(kw) in text,
             "inMetaKeywords": norm(kw) in norm(p["keywords"])}
            for kw in [derived.get("primaryKeyword", ""),
                       *derived.get("secondaryKeywords", "").split(";")] if kw.strip()
        ]
        doc["imageSpecs"] = [
            {**img, "exactAltPresent": any(norm(img["alt"]) == norm(i["alt"]) for i in p["images"]),
             "filenamePresent": any(i["src"].endswith(img["file"]) for i in p["images"])}
            for img in derived.get("images", [])
        ]
        schema_field = fields.get("Schema", "").split("JSON-LD:")[0]
        required = [t for t in ("Physician", "Person", "Organization", "WebSite",
                               "FAQPage", "BreadcrumbList", "MedicalWebPage", "ProfilePage",
                               "ContactPage", "CollectionPage", "WebPage", "Article")
                    if re.search(r"\b" + t + r"\b", schema_field)]
        doc["schemaChecks"] = [{"type": t, "present": t in p["schemaTypes"]} for t in required]
    for row in excel:
        p = live[row["route"]]
        row["checks"] = {
            k: norm(row[k] or "") == norm(p["h1"][0] if k == "h1" and p["h1"] else p.get(k, ""))
            for k in ("title", "description", "h1")
        }
        row["keywordChecks"] = [
            {"keyword": kw.strip(), "inMetaKeywords": norm(kw) in norm(p["keywords"]),
             "inBody": norm(kw) in norm(p["text"])}
            for kw in [str(row["primaryKeyword"] or ""),
                       *str(row["secondaryKeywords"] or "").split(";")] if kw.strip()
        ]
    link_targets = {
        link["url"].split("#")[0] for p in live.values() for link in p["links"]
        if urlparse(link["url"]).netloc == "drrituaurora.com" and not link["url"].startswith("mailto:")
    }
    asset_targets = {a for p in live.values() for a in p["assets"]
                     if urlparse(a).netloc == "drrituaurora.com"}
    def status(url):
        try:
            r = requests.get(url, timeout=35)
            return {"url": url, "http": r.status_code, "finalUrl": r.url}
        except Exception as exc:
            return {"url": url, "http": 0, "error": str(exc)}
    with ThreadPoolExecutor(max_workers=5) as pool:
        links = list(pool.map(status, sorted(link_targets)))
        assets = list(pool.map(status, sorted(asset_targets)))
        technical = list(pool.map(status, [
            BASE + "/robots.txt", BASE + "/sitemap.xml",
            BASE + "/not-a-real-page-audit-check/",
            BASE + "/.env", BASE + "/database/hostinger.sql",
            BASE + "/app/config/config.php", BASE + "/admin/login.php",
        ]))
    result = {"checkedAt": datetime.now(ZoneInfo("Asia/Kolkata")).isoformat(),
              "base": BASE, "sources": {p.name: hashlib.sha256(p.read_bytes()).hexdigest() for p in (DOC, XLS)},
              "docs": docs, "excel": excel, "live": live, "links": links,
              "assets": assets, "technical": technical}
    (OUT / "audit.json").write_text(json.dumps(result, ensure_ascii=False, indent=2))
    print("DOC pages:", len(docs), "Excel rows:", len(excel), "Unique routes:", len(routes))
    print("HTTP:", {str(code): sum(p["http"] == code for p in live.values()) for code in {p["http"] for p in live.values()}})
    print("Raw DOC metadata matches:", {k: sum(d["metadata"][k]["match"] for d in docs) for k in ("title", "description", "h1")})
    print("Excel matches:", {k: sum(d["checks"][k] for d in excel) for k in ("title", "description", "h1")})
    print("Unmatched raw source blocks:", sum(len(d["unmatched"]) for d in docs))
    print("Bad links:", [p for p in links if p["http"] != 200])
    print("Bad assets:", [p for p in assets if p["http"] != 200])


if __name__ == "__main__":
    main()
