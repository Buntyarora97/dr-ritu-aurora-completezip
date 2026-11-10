---
name: Hosting export routing
description: Preserve preview route behavior when exporting this PHP site to shared hosting.
---
Use the same source-aware dispatcher for shared-hosting exports rather than relying on the older public-directory rewrite list.

**Why:** The preview prioritizes the supplied Word document routes, while the older Apache rewrite list does not cover that same route set. Exporting only the older rewrites can change which content visitors receive.

**How to apply:** Package a root front controller with Apache/LiteSpeed rewrite and private-directory deny rules, and test the packaged site against a fresh content-only database import. Confirm actual host rewrite behavior after upload; PHP test-server checks alone cannot prove it.
