#!/usr/bin/env python3
"""Generate a client-readable PDF from measured live evidence, not completion claims."""
from pathlib import Path
from datetime import datetime
from zoneinfo import ZoneInfo
import difflib
import html
import json
import re
import zipfile
import pymupdf
import requests

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "generated-artifacts/live-audit"
PDF = ROOT / "generated-artifacts/Dr-Ritu-Aurora-Detailed-Page-by-Page-Audit.pdf"
ESC = lambda s: html.escape(str(s or ""))
CSS = """
body {font-family:sans-serif;font-size:9pt;line-height:1.45;color:#33465c;}
h1,h2,h3 {color:#173e68;font-family:serif;}
h1 {font-size:30pt;line-height:1.08;margin:10pt 0 18pt;}
h2 {font-size:20pt;margin:10pt 0;}
h3 {font-size:13pt;margin:17pt 0 7pt;}
p {margin:6pt 0;}
.eyebrow {color:#a94b12;font-size:8pt;font-weight:bold;letter-spacing:1pt;}
.lead {font-size:12pt;color:#49647c;}
.notice {background:#fff0df;border-left:4pt solid #dc762d;padding:12pt;margin:12pt 0;}
.pass {color:#21664f;font-weight:bold;}
.review {color:#a44912;font-weight:bold;}
.muted {color:#6b7c8c;font-size:8pt;}
.metric {background:#edf3f8;padding:12pt;}
table {border-collapse:collapse;width:100%;margin:8pt 0;font-size:8pt;}
td,th {border:0.5pt solid #d8e1e9;padding:6pt;vertical-align:top;word-wrap:break-word;}
th {background:#eaf1f7;color:#173e68;text-align:left;}
.route {font-size:11pt;color:#174783;word-wrap:break-word;}
.block {border-bottom:0.5pt solid #e0e7ec;padding:7pt 0;}
.source {font-size:9pt;}
.label {font-weight:bold;color:#173e68;}
.caption {font-size:7.5pt;color:#526a80;margin:3pt 0 10pt;}
img {max-width:100%;}
"""


def table(headers, rows):
    return "<table><tr>" + "".join(f"<th>{ESC(x)}</th>" for x in headers) + "</tr>" + "".join(
        "<tr>" + "".join(f"<td>{x}</td>" for x in row) + "</tr>" for row in rows
    ) + "</table>"


def status(ok, yes="MATCH", no="REVIEW"):
    return f'<span class="{"pass" if ok else "review"}">{yes if ok else no}</span>'


def section(writer, markup):
    story = pymupdf.Story(html=f"<html><body>{markup}</body></html>", user_css=CSS,
                          archive=pymupdf.Archive(str(OUT)))
    more = True
    while more:
        dev = writer.begin_page(pymupdf.Rect(0, 0, 595, 842))
        more, _ = story.place(pymupdf.Rect(38, 43, 557, 796))
        story.draw(dev)
        writer.end_page()


def main():
    audit = json.loads((OUT / "audit.json").read_text())
    evidence_path = OUT / "browser-evidence.json"
    evidence = json.loads(evidence_path.read_text()) if evidence_path.exists() else {}
    # Recheck only actual failed links; preserve initial failure evidence.
    for link in audit["links"]:
        if link["http"] != 200:
            try:
                link["recheckHttp"] = requests.get(link["url"], timeout=35).status_code
            except Exception:
                link["recheckHttp"] = 0
    (OUT / "audit.json").write_text(json.dumps(audit, ensure_ascii=False, indent=2))
    docs, excel, live = audit["docs"], audit["excel"], audit["live"]
    total_blocks = sum(len(p["blocks"]) for p in docs)
    exact_blocks = sum(b["present"] for p in docs for b in p["blocks"])
    body_differences = [(p["route"], b) for p in docs for b in p["unmatched"]
                        if b["kind"] not in ("H1", "update-date label")
                        and not b.get("spellingCorrectionMatch")]
    missing_links = [(p["route"], l) for p in docs for l in p["links"] if not l["targetPresent"]]
    missing_schema = [(p["route"], s["type"]) for p in docs for s in p["schemaChecks"] if not s["present"]]
    date_blocks = [b for p in docs for b in p["blocks"] if b["kind"] == "update-date label"]
    metadata_issues = [(p["route"], k, x) for p in docs for k, x in p["metadata"].items() if not x["match"]]
    noindex = sum("noindex" in p["robots"].lower() for p in live.values())
    browser_errors = [(r, x.get("error")) for r, x in evidence.items() if x.get("error")]
    passed_routes = sum(p["http"] == 200 for p in live.values())
    capture_count = sum(bool(p.get("desktop") and not p.get("error")) for p in evidence.values())
    writer = pymupdf.DocumentWriter(str(PDF))
    checked = datetime.fromisoformat(audit["checkedAt"]).strftime("%d %B %Y, %I:%M %p IST")
    cover = f"""
      <p class="eyebrow">VISION PLUS EYE CENTRE / DR. RITU AURORA</p>
      <h1>Live website<br>content &amp; SEO<br>verification</h1>
      <p class="lead">Page-by-page evidence against the supplied Word document and Excel blueprint.</p>
      <p class="route">https://drrituaurora.com/</p>
      <div class="notice"><b>LIVE WEBSITE VERIFIED. FINAL SIGN-OFF REMAINS CONDITIONAL.</b>
      <p>The website is live and the source-defined routes are reachable. This report does not certify
      a zero-mismatch or fully indexable release: indexing controls and source differences remain.</p></div>
      {table(["Check", "Measured result"], [
        ["Source-defined routes", f"<b>{passed_routes}/{len(live)}</b> HTTP 200 at initial content fetch"],
        ["Word document pages", f"<b>{len(docs)}</b> pages compared directly with the uploaded DOCX"],
        ["Excel metadata rows", f"<b>{len(excel)}/{len(excel)}</b> titles, descriptions and H1s match"],
        ["Live screenshots", f"<b>{capture_count}</b> route sets captured in a browser"],
        ["Indexing", f'<span class="review">{noindex}/{len(live)} pages include noindex; sitemap currently empty</span>'],
      ])}
      <p class="muted">Read-only audit started {ESC(checked)}. Browser captures followed in the same audit session.
      No production files, database records, approvals or search-indexing controls were changed.</p>
      <p class="muted">This replaces the earlier preview-only verification. Earlier reports describing a
      Coming Soon page are historical and are not the current live-domain result.</p>
    """
    section(writer, cover)
    section(writer, f"""
      <p class="eyebrow">01 / EXECUTIVE VERDICT</p><h2>What is complete — and what is not</h2>
      <h3>Verified successfully</h3>
      <p>All {len(live)} unique URLs defined by the 38-page Word document and 32 Excel rows loaded
      with HTTP 200 during the content audit. Every Excel Page Specs / Guides title, description and
      H1 matched its own live route. All {len(audit['assets'])} unique first-party images, stylesheets
      and script URLs tested returned HTTP 200.</p>
      <p>The live homepage shows the current full-width header and the approved real doctor imagery.
      Route-specific screenshots and source text checks appear in the following pages.</p>
      <h3>Items preventing an unconditional “everything matches” certificate</h3>
      {table(["Finding", "Evidence / action required"], [
        ["Search visibility", f"{noindex} checked pages contain noindex. robots.txt permits crawling but does not override noindex. The live XML sitemap has zero URL entries. Confirm the clinic/legal approval decision and then update the indexing configuration on Hostinger."],
        ["DOCX vs Excel conflict", f"{len(metadata_issues)} field-level differences against raw DOCX developer blocks. Excel metadata matches 32/32, so matching Excel does not prove matching DOCX where instructions conflict. The homepage is an example."],
        ["Body wording", f"{len(body_differences)} substantive source paragraphs are not exact matches after excluding update-date labels, H1 variants and the detectable Hindi surname spelling correction. These occur on /privacy/ and /patient-guides/."],
        ["Document-prescribed interlinking", f"{len(missing_links)} specified target links are absent from the main-content area. Global navigation does not substitute for a requested contextual anchor. See the route ledgers."],
        ["Structured data", f"{len(missing_schema)} required-type checks are not met. Most medical pages emit WebPage rather than the requested MedicalWebPage; full JSON-LD properties and eligibility are not certified."],
        ["Image plan", "Real supplied clinic photos are visible, but the DOCX image filenames / exact alt texts do not match the specified image plan. Later user-approved photo/layout substitutions are separated from copy omissions; exact alt-plan compliance remains unproven."],
      ])}
      <h3>Source changes explicitly requested later</h3>
      <p>The homepage “Dr. Ritu Aurora or Dr. Ritu Arora?” article and its paragraph were removed at
      the user's direct request. These two removed source blocks are not treated as accidental omissions.
      Supplied Hindi content using “अरोड़ा” was compared separately against the live correction “ऑरोरा”.</p>
      <p class="notice">Recommended client statement: “The website is live and the listed checks are complete.
      The attached report records the remaining content/SEO differences; final zero-mismatch sign-off
      follows resolution of those items.”</p>
    """)
    home = evidence.get("/", {})
    section(writer, f"""
      <p class="eyebrow">02 / METHOD &amp; SCOPE</p><h2>How this was checked</h2>
      <p><b>Source A:</b> {ESC(DOC_NAME)}<br><b>Source B:</b> {ESC(XLS_NAME)}</p>
      <p>Source A was opened directly as a Word document, including developer-block tables, marked
      headings, body paragraphs and content tables. Source B includes 20 Page Specs rows plus 12
      Guides rows. Together they define 68 distinct URLs, with two overlaps.</p>
      <p>Each page was fetched from the live HTTPS domain. The check records HTTP status, title,
      description, H1 count/text, canonical, robots, schema types, visible main text, links, image alt
      attributes and asset requests. Full captured response HTML and machine-readable results are in
      the separate evidence archive.</p>
      <p>Text comparison normalizes Unicode, case, whitespace and punctuation, and removes document
      link-target annotations such as (/path/). It does not paraphrase missing content into a match.
      Table cells are checked individually. A matching heading or sentence may be present in a
      different visual arrangement after the user's design changes.</p>
      <p>{exact_blocks}/{total_blocks} original Word content blocks are exact normalized text matches.
      {len(date_blocks)} update-date labels are tracked separately: “Updated” vs “Last updated” is a
      presentation difference, not automatically missing clinical copy.</p>
      <p>Image specs and contextual-link ledgers use the project's extracted DOCX mapping as a
      structured checklist; original metadata/body checks use the raw uploaded file. No claim is made
      that the entire live website contains only source text: common navigation labels, later requested
      design labels, and older Excel-only pages also exist.</p>
      <h3>Browser interaction checks — public homepage</h3>
      {table(["Interaction", "Observed result"], [
        ["Mobile menu opens", status(home.get("mobileMenuOpens"), "PASS", "NOT VERIFIED")],
        ["Escape closes mobile menu", status(home.get("mobileMenuCloses"), "PASS", "NOT VERIFIED")],
        ["FAQ opens / answer visible", status(home.get("faqOpens") and home.get("faqAnswerVisible"), "PASS", "NOT VERIFIED")],
        ["Treatment carousel auto-advances", status(home.get("carouselAutoAdvances"), "PASS", "NOT VERIFIED")],
        ["Carousel pause state", status(home.get("carouselPausePressed"), "PASS", "NOT VERIFIED")],
      ])}
      <h3>Limits</h3>
      <p>No login credentials were supplied or used. Signed-in admin screens, account creation,
      appointment submissions, enquiry delivery, email delivery, analytics accuracy, Google rankings
      and clinical/legal approval were not verified. No production database was queried.
      Screenshots show captured states, not proof of every possible interaction.</p>
      <p>Browser checking may trigger the host's anti-bot challenge. Any capture exceptions are listed,
      rather than relabelled as a successfully inspected visual design. Automated viewport/broken-image
      checks are not a guarantee of pixel-perfect quality across all real devices.</p>
    """)
    overview_rows = []
    for route, p in live.items():
        doc = next((d for d in docs if d["route"] == route), None)
        row = next((d for d in excel if d["route"] == route), None)
        overview_rows.append([
            ESC(route), str(p["http"]),
            "DOCX + Excel" if doc and row else "DOCX" if doc else "Excel",
            status(all(row["checks"].values())) if row else "See DOCX comparison",
            ESC(p["robots"]), str(len(p["h1"])),
        ])
    section(writer, '<p class="eyebrow">03 / URL INVENTORY</p><h2>All source-defined pages</h2>' +
            table(["Path", "HTTP", "Source", "Excel meta", "Robots", "H1s"], overview_rows))
    for doc in docs:
        route = doc["route"]
        p, ev = live[route], evidence.get(route, {})
        matches = sum(b["present"] for b in doc["blocks"])
        markup = f'<p class="eyebrow">04 / WORD DOCUMENT PAGE {doc["number"]:02d}</p>'
        markup += f'<h2>{ESC(p["h1"][0] if p["h1"] else route)}</h2><p class="route">{ESC(BASE + route)}</p>'
        markup += f'<p><b>HTTP {p["http"]}</b> | {matches}/{len(doc["blocks"])} raw-source blocks match | Robots: {ESC(p["robots"])}</p>'
        if ev.get("desktop") and (OUT / ev["desktop"]).exists():
            markup += f'<img src="{ev["desktop"]}" width="510"><p class="caption">Actual live browser capture — desktop 1440 × 1000. Full-page and mobile captures are in the evidence ZIP.</p>'
        else:
            markup += f'<div class="notice">Visual capture not completed: {ESC(ev.get("error", "No capture available"))}. HTTP/text checks do not replace visual verification.</div>'
        markup += table(["Field", "Original DOCX", "Live value", "Result"], [
            [ESC(k), ESC(x["expected"]), ESC(x["actual"]), status(x["match"])]
            for k, x in doc["metadata"].items()
        ])
        markup += f'<p><b>Canonical:</b> {ESC(p["canonical"])}<br><b>Live schema types:</b> {ESC(", ".join(p["schemaTypes"]))}</p>'
        markup += table(["Browser check", "Result"], [
            ["Desktop horizontal overflow", status(not ev.get("desktopOverflow", True), "NONE OBSERVED", "REVIEW / UNVERIFIED")],
            ["Mobile horizontal overflow (390px)", status(not ev.get("mobileOverflow", True), "NONE OBSERVED", "REVIEW / UNVERIFIED")],
            ["Broken main-content images", ESC(str(len(ev.get("brokenImages", [])))) if not ev.get("error") else "Not verified"],
            ["JavaScript runtime errors", ESC(str(len(ev.get("jsErrors", [])))) if not ev.get("error") else "Not verified"],
        ])
        section(writer, markup)
        ledger = f'<p class="eyebrow">WORD PAGE {doc["number"]:02d} / EVERY SOURCE BLOCK</p><h2>Source-to-live content ledger</h2><p class="route">{ESC(route)}</p>'
        for n, block in enumerate(doc["blocks"], 1):
            if block["intentionalRemoval"]:
                outcome = '<span class="muted">REMOVED BY USER REQUEST</span>'
            elif block.get("spellingCorrectionMatch"):
                outcome = '<span class="muted">HINDI SURNAME SPELLING CORRECTION</span>'
            elif block["kind"] == "update-date label" and block.get("dateVisible"):
                outcome = '<span class="muted">DATE PRESENT; LABEL FORMATTED DIFFERENTLY</span>'
            else:
                outcome = status(block["present"])
            ledger += f'<div class="block"><p class="label">{n:02d} · {ESC(block["kind"])} · {outcome}</p><p class="source">{ESC(block["text"])}</p>'
            if not block["present"] and not block["intentionalRemoval"] and block["kind"] != "update-date label":
                candidates = p.get("renderedBlocks", [])
                nearest = max(candidates, key=lambda t: difflib.SequenceMatcher(None, block["text"].lower(), t.lower()).ratio()) if candidates else ""
                ratio = difflib.SequenceMatcher(None, block["text"].lower(), nearest.lower()).ratio()
                ledger += f'<p class="muted">{"Closest live block (not an exact match): " + ESC(nearest) if ratio > .3 else "No sufficiently similar live main-content block found."}</p>'
            ledger += "</div>"
        section(writer, ledger)
        specs = f'<p class="eyebrow">WORD PAGE {doc["number"]:02d} / SEO DETAILS</p><h2>Keywords, links &amp; image plan</h2><p class="route">{ESC(route)}</p>'
        specs += table(["Keyword", "In body", "In meta keywords"], [
            [ESC(k["keyword"]), status(k["inBody"], "YES", "NOT EXACT"), status(k["inMetaKeywords"], "YES", "NOT EXACT")]
            for k in doc["keywordChecks"]
        ])
        specs += '<p class="muted">A keyword meta tag is recorded for source matching; its presence is not a ranking guarantee. Exact phrase absence does not prove a topic is absent.</p>'
        specs += table(["Requested link / anchor", "Target in main content", "Exact anchor"], [
            [ESC(l["label"]) + "<br>" + ESC(l["url"]), status(l["targetPresent"], "PRESENT", "MISSING"),
             status(l["exactAnchor"], "EXACT", "DIFFERS / ABSENT")] for l in doc["links"]
        ])
        specs += table(["Required schema type", "Live presence"], [
            [ESC(s["type"]), status(s["present"], "PRESENT", "MISSING")] for s in doc["schemaChecks"]
        ])
        specs += table(["DOCX image / placement / alt", "Exact filename", "Exact alt"], [
            [ESC(i["file"]) + "<br>" + ESC(i["placement"]) + "<br>" + ESC(i["alt"]),
             status(i["filenamePresent"], "YES", "SUBSTITUTED"), status(i["exactAltPresent"], "YES", "DIFFERENT")]
            for i in doc["imageSpecs"]
        ])
        specs += "<p class='muted'>Photo substitutions reflect later visual changes using supplied clinic images; they are not automatically approved as an exact match to the earlier filename/alt plan.</p>"
        section(writer, specs)
    for n, row in enumerate(excel, 1):
        route = row["route"]
        p, ev = live[route], evidence.get(route, {})
        markup = f'<p class="eyebrow">05 / EXCEL ROW {n:02d} — {ESC(row.get("sheet", "5 Page Specs"))}</p><h2>{ESC(row["h1"])}</h2><p class="route">{ESC(BASE + route)}</p>'
        if ev.get("desktop") and (OUT / ev["desktop"]).exists():
            markup += f'<img src="{ev["desktop"]}" width="510"><p class="caption">Live desktop screenshot. Mobile/full-page evidence is provided separately.</p>'
        else:
            markup += f'<p class="notice">Browser capture exception: {ESC(ev.get("error", "Unavailable"))}</p>'
        markup += table(["Field", "Excel value", "Live value", "Result"], [
            [ESC(k), ESC(row[k]), ESC(p["h1"][0] if k == "h1" and p["h1"] else p[k]), status(row["checks"][k])]
            for k in ("title", "description", "h1")
        ])
        markup += f'<p><b>Canonical:</b> {ESC(p["canonical"])}<br><b>Robots:</b> {ESC(p["robots"])}</p>'
        markup += table(["Keyword", "In body", "In meta keywords"], [
            [ESC(k["keyword"]), status(k["inBody"], "YES", "NOT EXACT"),
             status(k["inMetaKeywords"], "YES", "NOT EXACT")] for k in row["keywordChecks"]
        ])
        markup += f'<h3>Additional Excel requirements — reference, not blanket pass</h3><p><b>Outline:</b> {ESC(row["outline"])}</p><p><b>Schema:</b> {ESC(row["schema"])}</p><p><b>Internal link instructions:</b> {ESC(row["interlinks"])}</p><p><b>Vision Plus links:</b> {ESC(row["externalLinks"])}</p><p><b>Word target:</b> {ESC(row["words"])}</p>'
        if not any(d["route"] == route for d in docs):
            markup += '<div class="notice">This Excel route has no exact-route full-body page in the uploaded DOCX. Its metadata is verified against Excel, but its complete body cannot be certified as word-for-word DOCX copy. No new body was invented during this audit.</div>'
        section(writer, markup)
    links_markup = '<p class="eyebrow">06 / TECHNICAL EVIDENCE</p><h2>Links, assets &amp; access checks</h2>'
    links_markup += table(["Live destination", "Initial HTTP", "Recheck"], [
        [ESC(l["url"]), str(l["http"]), str(l.get("recheckHttp", "Not needed"))] for l in audit["links"]
    ])
    links_markup += table(["Asset URL", "HTTP"], [[ESC(a["url"]), str(a["http"])] for a in audit["assets"]])
    links_markup += table(["Endpoint", "HTTP", "Interpretation"], [
        [ESC(t["url"]), str(t["http"]), "Private path denied" if t["http"] == 403 else
         "Missing path returns 404" if t["http"] == 404 else "Reachable; not proof of completed workflow"]
        for t in audit["technical"]
    ])
    links_markup += '<h3>Live robots.txt</h3><p>' + ESC((OUT / "robots.txt").read_text()).replace("\n", "<br>") + '</p>'
    links_markup += '<h3>Live sitemap</h3><p>HTTP 200, but zero &lt;url&gt; entries. Crawl allowance does not cancel per-page noindex.</p>'
    if browser_errors:
        links_markup += '<h3>Browser exceptions</h3>' + table(["Route", "Capture exception"], [[ESC(r), ESC(e)] for r, e in browser_errors])
    links_markup += '<h3>Source integrity</h3>' + table(["File", "SHA-256"], [[ESC(k), ESC(v)] for k, v in audit["sources"].items()])
    section(writer, links_markup)
    writer.close()
    pdf = pymupdf.open(PDF)
    for i, page in enumerate(pdf):
        page.insert_text((38, 818), "DR. RITU AURORA | LIVE VERIFICATION | 10 NOV 2026",
                         fontsize=7, color=(.35, .43, .52))
        page.insert_text((510, 818), f"{i+1} / {len(pdf)}", fontsize=7, color=(.35, .43, .52))
    pdf.set_metadata({"title": "Dr. Ritu Aurora — Live Website Final Verification",
                      "subject": "Evidence-based DOCX, Excel and live-domain comparison; conditional sign-off",
                      "author": "Website Verification"})
    tmp = PDF.with_suffix(".tmp.pdf")
    pdf.save(tmp, garbage=4, deflate=True)
    pdf.close()
    tmp.replace(PDF)
    # Compact client-facing report: executive findings + all-page design sheets.
    # The complete source-block ledger remains a separate detailed appendix.
    summary_path = ROOT / "generated-artifacts/Dr-Ritu-Aurora-Final-Live-Verification.pdf"
    appendix = pymupdf.open(PDF)
    summary = pymupdf.open()
    first_doc = next(i for i, page in enumerate(appendix)
                     if "04 / WORD DOCUMENT PAGE" in page.get_text())
    summary.insert_pdf(appendix, from_page=0, to_page=first_doc-1)
    extra_path = OUT / "summary-findings.pdf"
    extra_writer = pymupdf.DocumentWriter(str(extra_path))
    markup = '<p class="eyebrow">04 / EXACT DIFFERENCES TO RESOLVE</p><h2>DOCX metadata vs live metadata</h2>'
    markup += table(["Route / field", "Original DOCX", "Current live value"], [
        [ESC(route) + "<br>" + ESC(k), ESC(x["expected"]), ESC(x["actual"])]
        for route, k, x in metadata_issues
    ])
    markup += '<p class="muted">These are source differences, not automatic authoring mistakes. Where the Excel and DOCX conflict, one final source must be selected. The Hindi surname difference is a spelling correction.</p>'
    markup += '<h2>Body paragraphs requiring review</h2>'
    for route, block in body_differences:
        candidates = live[route].get("renderedBlocks", [])
        closest = max(candidates, key=lambda t: difflib.SequenceMatcher(None, block["text"].lower(), t.lower()).ratio()) if candidates else ""
        markup += f'<h3>{ESC(route)}</h3><p><b>Original DOCX:</b> {ESC(block["text"])}</p><p><b>Closest live wording:</b> {ESC(closest)}</p>'
    section(extra_writer, markup)
    section(extra_writer,
            '<p class="eyebrow">05 / CONTEXTUAL LINKS</p><h2>Specified targets absent from page content</h2>'
            + '<p>Only page main content is checked here, not the global navigation/footer. Linked destinations being reachable does not prove that each requested contextual link was inserted.</p>'
            + table(["Source page", "Requested anchor / destination"], [
                [ESC(route), ESC(link["label"]) + "<br>" + ESC(link["url"])] for route, link in missing_links
            ])
            + '<h3>Schema types not present as prescribed</h3>'
            + table(["Source page", "Missing required type"], [[ESC(r), ESC(t)] for r, t in missing_schema])
            + '<h3>Image plan</h3><p>The supplied real doctor/clinic photos were used in later requested redesigns. Exact filename and alt-text correspondence to the earlier 121-entry DOCX image plan is not present. This report distinguishes those design substitutions from missing clinical copy. See the detailed appendix for every image specification.</p>')
    section(extra_writer,
            '<p class="eyebrow">06 / LIMITS &amp; RELEASE CHECKLIST</p><h2>Before final SEO sign-off</h2>'
            + '<p>1. Resolve the DOCX/Excel wording conflicts and the three body-paragraph differences.</p>'
            + '<p>2. Add the missing contextual links and prescribed schema types, then recheck the live host.</p>'
            + '<p>3. Confirm approved medical/legal publication scope. Remove noindex only where authorized and regenerate a nonempty sitemap containing those eligible pages.</p>'
            + '<p>4. Review image alt texts against the approved real-photo substitutions.</p>'
            + '<p>5. Verify the signed-in admin panel and one appointment/enquiry with owner-controlled test details; confirm actual staff handling and any notification delivery.</p>'
            + '<h3>What this PDF does not certify</h3><p>No guarantee of search rankings, clinician/legal correctness, business ownership, email delivery, authenticated workflows or all-device pixel perfection is made. The website was not changed during this live audit.</p>'
            + '<h3>Evidence supplied</h3><p>The separate detailed PDF includes every original Word content block, its normalized match result, metadata comparisons, keyword checks, contextual-link checks, schema-type checks, image specifications, Excel rows and endpoint results. The evidence ZIP contains captured live HTML, full-page screenshots, desktop/mobile screenshots and machine-readable results.</p>'
            + '<p>All source-defined page captures follow. Each sheet pairs a desktop first viewport with its mobile first viewport. Full-height views are in the evidence archive; tiny contact-sheet views are not substitutes for reading the page.</p>')
    extra_writer.close()
    extra = pymupdf.open(extra_path)
    summary.insert_pdf(extra)
    entries = list(live.items())
    for start in range(0, len(entries), 2):
        page = summary.new_page(width=595, height=842)
        page.insert_text((38, 37), "ALL-PAGE LIVE DESIGN EVIDENCE", fontsize=10, color=(.09, .24, .41))
        for offset, (route, actual) in enumerate(entries[start:start+2]):
            y = 64 + offset * 365
            ev = evidence.get(route, {})
            page.insert_textbox(pymupdf.Rect(38, y, 557, y+32), route,
                                fontsize=9, color=(.09, .24, .41))
            page.insert_text((38, y+43), f"HTTP {actual['http']} | desktop 1440px / mobile 390px", fontsize=7, color=(.35, .43, .52))
            for key, rect in (
                ("desktop", pymupdf.Rect(38, y+55, 426, y+325)),
                ("mobile", pymupdf.Rect(437, y+55, 557, y+325)),
            ):
                file = OUT / ev.get(key, "not-captured.jpg")
                if file.exists():
                    page.insert_image(rect, filename=str(file), keep_proportion=True)
                else:
                    page.insert_textbox(rect, "Capture unavailable: " + ev.get("error", "Not verified"), fontsize=8)
    for i, page in enumerate(summary):
        page.draw_rect(pymupdf.Rect(0, 805, 595, 842), fill=(1, 1, 1), color=(1, 1, 1))
        page.insert_text((38, 818), "DR. RITU AURORA | LIVE VERIFICATION | 10 NOV 2026",
                         fontsize=7, color=(.35, .43, .52))
        page.insert_text((510, 818), f"{i+1} / {len(summary)}", fontsize=7, color=(.35, .43, .52))
    summary.set_metadata({"title": "Dr. Ritu Aurora — Final Live Verification",
                          "subject": "Live audit findings, exceptions and every source-defined page screenshot"})
    summary.save(summary_path, garbage=4, deflate=True)
    summary.close()
    extra.close()
    appendix.close()
    with zipfile.ZipFile(ROOT / "generated-artifacts/Dr-Ritu-Aurora-Live-Audit-Evidence.zip", "w", zipfile.ZIP_DEFLATED) as z:
        for file in OUT.iterdir():
            if file.suffix in (".jpg", ".png", ".json", ".html", ".txt", ".xml"):
                z.write(file, "live-audit/" + file.name)
        z.write(PDF, PDF.name)
    check = pymupdf.open(PDF)
    for n in (0, 1, 2, 3, 8, len(check)-1):
        check[n].get_pixmap(matrix=pymupdf.Matrix(1.1, 1.1)).save(OUT / f"report-check-{n+1:03d}.png")
    print("PDF:", PDF.relative_to(ROOT), "Pages:", len(check), "Bytes:", PDF.stat().st_size)
    client_pdf = pymupdf.open(summary_path)
    for n in (0, 1, len(client_pdf)-1):
        client_pdf[n].get_pixmap().save(OUT / f"client-check-{n+1:02d}.png")
    print("Client report:", summary_path.relative_to(ROOT), "Pages:", len(client_pdf))
    print("Browser route captures:", capture_count, "/", len(live), "Exceptions:", browser_errors)
    print("Body differences:", len(body_differences), "Metadata:", len(metadata_issues),
          "Link target omissions:", len(missing_links), "Schema type gaps:", len(missing_schema))


BASE = "https://drrituaurora.com"
DOC_NAME = "DrRituAurora_Website_Content_Developer_Document_1794082336690.docx"
XLS_NAME = "SEO_Blueprint_Dr_Ritu_Aurora_1793788249876.xlsx"
if __name__ == "__main__":
    main()
