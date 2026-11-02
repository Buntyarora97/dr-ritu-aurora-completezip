USE dr_ritu_aurora;

-- ============ ROLES ============
INSERT INTO roles (id, role_name, description) VALUES
(1,'Super Admin','Full access to every module'),
(2,'Content Editor','Manage content, blog, FAQs, treatments'),
(3,'Appointment Manager','Manage appointment enquiries only'),
(4,'SEO Manager','Manage SEO metadata and settings'),
(5,'Read-Only Reviewer','View-only access'),
(6,'Doctor Admin','Review and approve clinical content');

-- ============ DOCTOR PROFILE ============
INSERT INTO doctor_profiles (id, full_name, designation, subtitle, short_bio, full_bio, experience_statement, clinical_expertise, photo, hero_photo, registration_council, registration_number, registration_year, email, meta_title, meta_description) VALUES
(1, 'Dr. Ritu Aurora', 'Medical Director | Cataract & Refractive Consultant', 'Ophthalmologist & Eye Surgeon',
'Dr. Ritu Aurora is an ophthalmologist, cataract and refractive consultant, and Medical Director of Vision Plus Eye Centre, Noida. Her clinical approach focuses on detailed eye assessment, informed treatment decisions, individualised surgical planning and clear communication with patients.',
'Dr. Ritu Aurora is an ophthalmologist associated with Vision Plus Eye Centre, a specialist eye-care practice serving Noida and Greater Noida West. The clinic profile identifies her as an M.S. Ophthalmology-qualified cataract and refractive consultant.\n\nAs Co-founder and Medical Director of Vision Plus Eye Centre, Dr. Aurora supports an approach to eye care built around careful examination, responsible treatment recommendations, modern ophthalmic techniques and patient education.\n\nHer clinical focus includes cataract surgery, refractive solutions and broader ophthalmic practice. She believes patients should understand their diagnosis, available alternatives, benefits and risks of a proposed procedure, and what to expect during recovery.',
'Current practice: Cataract & Refractive Consultant at Vision Plus Eye Centre, Noida.',
'Cataract Surgery | Phacoemulsification | Intraocular Lens Selection | LASIK Consultation | ICL Consultation | Astigmatism Correction | Comprehensive Eye Care',
NULL, NULL,
 NULL, NULL, NULL,
'wecare@visionplus.net.in',
'Dr. Ritu Aurora | Cataract & Refractive Specialist in Noida',
'Dr. Ritu Aurora, ophthalmologist and Medical Director at Vision Plus Eye Centre, Noida. Cataract and refractive consultations with patient-focused care.');

-- ============ QUALIFICATIONS ============
INSERT INTO doctor_qualifications (degree, institution, year, description, verification_status, sort_order, status) VALUES
('M.S. Ophthalmology', NULL, NULL, 'Qualification wording listed on the official Vision Plus doctor profile. Institution and completion year require clinic confirmation.', 'verified', 1, 'published'),
('MBBS', 'Maulana Azad Medical College, New Delhi', NULL, 'Reported in public professional profiles; institution and completion year require clinic confirmation.', 'unverified', 2, 'draft');

-- ============ FELLOWSHIPS ============
INSERT INTO doctor_fellowships (title, institution, year, description, verification_status, status) VALUES
('Fellowship training in Cataract & IOL surgery', 'Iladevi Cataract & IOL Research Centre, Ahmedabad', NULL, 'Advanced training in cataract and intraocular lens surgery following postgraduate studies (per historical FICCI professional biography). Exact title and dates to be confirmed against certificate.', 'unverified', 'draft');

-- ============ EXPERIENCE ============
INSERT INTO doctor_experience (role, organization, start_year, end_year, is_current, description, sort_order, status) VALUES
('Medical Director & Cataract & Refractive Consultant', 'Vision Plus Eye Centre, Noida', NULL, NULL, 1, 'Co-founder and Medical Director; cataract, refractive and comprehensive ophthalmic care.', 1, 'published'),
('Senior Consultant (historical)', 'Max Healthcare', NULL, NULL, 0, 'Senior consultant and ophthalmology coordination responsibilities (per public professional listings).', 2, 'draft'),
('Associate (historical)', 'MMR Eye Institute', NULL, NULL, 0, 'Professional role per public directory listings; details to be reconciled with clinic records.', 3, 'draft'),
('Phaco training involvement (historical)', 'ICARE Eye Hospital, Noida', NULL, NULL, 0, 'Involvement in phacoemulsification training per public records.', 4, 'draft');

-- ============ MEMBERSHIPS ============
INSERT INTO doctor_memberships (organization, membership_type, status, sort_order) VALUES
('All India Ophthalmological Society', 'Professional membership (verify current status)', 'draft', 1),
('Delhi Ophthalmological Society', 'Professional membership (verify current status)', 'draft', 2),
('Noida Ophthalmological Society', 'Professional membership (verify current status)', 'draft', 3),
('FICCI Ladies Organization', 'Professional membership (verify current status)', 'draft', 4);

-- ============ CONTRIBUTIONS ============
INSERT INTO doctor_contributions (title, body, year, description, source_url, verification_status, status, sort_order) VALUES
('FICCI Health Insurance Group Standardisation Initiatives', 'FICCI', 2009, 'Identified among contributors associated with cataract-surgery treatment guidance in the FICCI Health Insurance Group standardisation report, July 2009. Precise attribution to be verified against the original report before publication.', NULL, 'unverified', 'draft', 1);

-- ============ TREATMENT CATEGORIES ============
INSERT INTO treatment_categories (id, name, slug, sort_order) VALUES
(1, 'Cataract Care', 'cataract-care', 1),
(2, 'Refractive Surgery', 'refractive-surgery', 2),
(3, 'Comprehensive Eye Care', 'comprehensive-eye-care', 3);

-- ============ TREATMENTS ============
INSERT INTO treatments (category_id, title, slug, summary, overview, symptoms, indications, diagnostics, procedure_details, benefits, risks, recovery, cost_notes, provider_type, medical_reviewer, status, sort_order, meta_title, meta_description) VALUES
(1, 'Cataract Surgery', 'cataract-surgery-noida',
'Advanced micro-incision cataract surgery (phacoemulsification) with individualised lens selection and careful surgical planning.',
'A cataract is a clouding of the natural lens of the eye. It develops gradually and is most commonly age-related. Cataract surgery removes the cloudy natural lens and replaces it with a clear artificial intraocular lens (IOL). Modern surgery is performed through a very small incision using ultrasound energy (phacoemulsification), usually without stitches.\n\nTreatment suitability depends on a detailed eye examination and a discussion of your visual needs.',
'Painless blurred or cloudy vision\nGlare from sunlight or headlights at night\nFading or yellowing of colours\nFrequent change of spectacle prescription\nDouble vision in one eye\nDifficulty reading in dim light',
'Cataract surgery is considered when cataract-related visual difficulty affects daily activities such as reading, driving, watching television or recognising faces — and when the patient wishes to proceed after understanding the options. Surgery is not automatically required for every cataract.',
'Comprehensive eye examination\nRefraction (spectacle power check)\nBiometry — precise measurement of eye length and corneal curvature for IOL power calculation\nSlit-lamp examination of the cataract\nEye pressure measurement\nRetinal evaluation (dilated examination where indicated)\nAdditional tests (e.g., corneal topography, OCT) where clinically useful',
'The procedure is usually performed under anaesthetic eye drops. A tiny incision is made at the edge of the cornea, the cloudy lens is broken up with ultrasound and removed, and a folded intraocular lens is inserted through the same small opening. The incision seals without stitches in most cases. The operation typically takes 15–30 minutes.',
'Restored clarity of vision for most patients\nQuick return to normal activities for many patients\nSmall, self-sealing incision\nOpportunity to reduce spectacle dependence with selected lens options',
'As with any surgery, risks include infection, inflammation, swelling, bleeding, retinal detachment (uncommon), posterior capsule opacification, and the possibility that spectacles may still be needed for some tasks. Your surgeon will discuss your individual risk profile.',
'Most patients resume light activities within a day or two. Eye drops are prescribed for several weeks. Avoid rubbing the eye, dusty environments and heavy lifting initially. Follow-up visits allow your surgeon to monitor healing.',
'Cost depends on the type of intraocular lens selected, the technology used and individual clinical factors. A personalised estimate is provided after consultation.',
'doctor','Dr. Ritu Aurora','published',1,
'Cataract Surgery in Noida | Dr. Ritu Aurora',
'Cataract surgery in Noida by Dr. Ritu Aurora — phacoemulsification, premium IOL options and careful surgical planning at Vision Plus Eye Centre, Sector 51 Noida.'),

(1, 'Intraocular Lens (IOL) Implantation', 'cataract-lens-options-noida',
'Monofocal, toric, multifocal and EDOF lens options — explained in simple language so you can make an informed choice.',
'An intraocular lens (IOL) is the artificial lens implanted inside the eye during cataract surgery. Lens choice influences how well you will see at different distances after surgery and whether you may still need spectacles.\n\nThere is no single "best lens" for everyone. Suitability depends on your eye measurements, retinal health, lifestyle and visual priorities.',
'Not applicable — an IOL is selected during cataract surgical planning based on measurements and discussion with your surgeon.',
'Patients undergoing cataract surgery who wish to understand the lens options available to them.',
'Biometry for lens power calculation\nCorneal curvature measurement\nDiscussion of visual priorities (distance, near, computer work, night driving)\nRetinal and ocular surface assessment',
'The selected IOL is implanted during cataract surgery through the micro-incision and unfolds into position behind the pupil.',
'Monofocal lenses: sharp focus at one distance, spectacles often needed for other distances.\nToric lenses: correct corneal astigmatism in addition to cataract.\nMultifocal / EDOF lenses: aim to reduce spectacle dependence for distance and near; may cause glare or halos in some patients and are not suitable for every eye.',
'Premium lenses may cause glare, halos or reduced contrast in some patients and do not suit every eye. Spectacles may still be needed for some tasks after any lens type.',
'Healing is the same as standard cataract surgery; adaptation to a multifocal lens can take a few weeks.',
'Lens cost varies by type (monofocal, toric, multifocal, EDOF). A detailed estimate is shared after measurements.',
'doctor','Dr. Ritu Aurora','published',2,
'Cataract Lens Options in Noida | Monofocal, Toric, Multifocal & EDOF | Dr. Ritu Aurora',
'Understand monofocal, toric, multifocal and EDOF intraocular lens options with Dr. Ritu Aurora at Vision Plus Eye Centre, Noida.'),

(2, 'LASIK Consultation & Surgery', 'lasik-surgery-noida',
'Comprehensive LASIK evaluation — eligibility, corneal measurements and honest advice about suitability and alternatives.',
'LASIK is a laser vision-correction procedure that reshapes the cornea to reduce dependence on spectacles or contact lenses for myopia, hyperopia and astigmatism.\n\nNot everyone is suitable. A thorough refractive work-up is essential before deciding.',
'Wanting freedom from spectacles or contact lenses for distance vision.',
'Stable spectacle prescription (generally unchanged for 12 months)\nAdequate corneal thickness\nNormal corneal shape on tomography\nHealthy ocular surface\nAge 18 or above\nNo uncontrolled eye disease\nNot pregnant or breastfeeding',
'Complete refraction\nCorneal topography and tomography (shape and thickness mapping)\nPachymetry (corneal thickness)\nTear film and ocular surface evaluation\nDilated retinal examination\nMeasurement of pupil size',
'A thin flap is created on the cornea, the excimer laser reshapes the underlying tissue in seconds, and the flap is repositioned. Both eyes are commonly treated on the same day. The procedure is brief and performed under anaesthetic drops.',
'Rapid visual recovery for most patients\nLong-standing, widely performed procedure\nHigh satisfaction in appropriately selected patients',
'Dry eye symptoms, glare or halos at night, under- or over-correction, flap-related issues, regression, and in rare cases infection. LASIK does not prevent age-related need for reading glasses.',
'Most patients return to work within 1–3 days. Lubricating drops are used for weeks. Avoid swimming and eye rubbing initially.',
'Cost depends on the laser platform and prescription. A personalised quotation is provided after the suitability work-up.',
'doctor','Dr. Ritu Aurora','published',3,
'LASIK Consultation in Noida | Dr. Ritu Aurora',
'LASIK consultation and surgery in Noida with Dr. Ritu Aurora. Honest eligibility assessment, corneal mapping and personalised advice at Vision Plus Eye Centre.'),

(2, 'Femto LASIK', 'femto-lasik-noida',
'Blade-free LASIK with femtosecond laser flap creation — precise, predictable and comfortable.',
'Femto LASIK replaces the mechanical microkeratome with a femtosecond laser to create the corneal flap, adding precision and customisation to the LASIK procedure. Please confirm current platform availability at Vision Plus Eye Centre when booking.',
'Seeking spectacle independence and preferring a blade-free flap creation method.',
'Same suitability criteria as standard LASIK, confirmed by detailed measurements.',
'Full refractive work-up including corneal tomography and pachymetry.',
'A femtosecond laser creates the flap, then the excimer laser reshapes the cornea. The flap is repositioned without stitches.',
'Precise flap architecture\nBlade-free procedure\nFast visual recovery',
'Similar overall risk profile to LASIK; premium cost; suitability still depends on corneal measurements.',
'Recovery comparable to standard LASIK for most patients.',
'Quoted individually after evaluation; femtosecond platforms carry a higher fee than conventional LASIK.',
'pending','Dr. Ritu Aurora','published',4,
'Femto LASIK in Noida | Blade-Free LASIK | Dr. Ritu Aurora',
'Femto LASIK (blade-free LASIK) information with Dr. Ritu Aurora, Vision Plus Eye Centre Noida. Precision flap creation, fast recovery.'),

(2, 'SMILE (Small-Incision Lenticule Extraction)', 'smile-noida',
'Keyhole laser vision correction — educational overview of SMILE compared with LASIK and other options.',
'SMILE is a minimally invasive refractive procedure in which a small lenticule of corneal tissue is removed through a tiny incision to correct myopia and astigmatism. It involves no flap.\n\nPlatform and surgeon availability at Vision Plus should be confirmed at the time of enquiry.',
'Myopia with or without astigmatism, with adequate corneal thickness and stable prescription.',
'Age 18+, stable prescription, adequate residual corneal thickness, healthy cornea and ocular surface.',
'Refraction, corneal tomography, pachymetry, ocular surface evaluation, dilated retinal check.',
'A femtosecond laser creates a thin lenticule inside the cornea, which is removed through a small (2–4 mm) incision.',
'Small incision\nNo flap\nSuitable for selected myopic patients\nPotentially less dry-eye impact than flap-based procedures in some studies',
'Visual recovery can be slightly slower than LASIK initially; enhancement options are more limited; glare/halos possible in some patients.',
'Most patients resume normal activity within a few days; vision stabilises over days to weeks.',
'Individually quoted after suitability assessment.',
'pending','Dr. Ritu Aurora','published',5,
'SMILE Laser Eye Surgery Noida | Educational Guide | Dr. Ritu Aurora',
'SMILE (small-incision lenticule extraction) explained — suitability, recovery and comparison with LASIK by Dr. Ritu Aurora, Noida.'),

(2, 'Implantable Collamer Lens (ICL)', 'icl-surgery-noida',
'An implantable lens for high refractive errors and patients unsuitable for corneal laser surgery.',
'An ICL is a thin, biocompatible lens implanted inside the eye, behind the iris and in front of the natural lens, to correct moderate to high myopia, hyperopia or astigmatism. It is a reversible alternative to laser vision correction for suitable patients.',
'High spectacle powers beyond typical laser ranges\nThin corneas or corneal shapes unsuitable for LASIK\nDry eyes that make laser surgery less desirable\nStable prescription in a patient 18–45 years old (typical range)',
'Age 18–45 (typical)\nStable prescription\nAdequate anterior chamber depth and endothelial cell count\nNo cataract or significant eye disease\nNot pregnant',
'Complete refraction\nAnterior chamber depth measurement\nCorneal endothelial cell count\nCorneal topography and pachymetry\nRetinal evaluation\nCalculation of ICL size and power',
'A small incision is made, the folded ICL is inserted and positioned behind the iris. The procedure takes about 15–20 minutes per eye, usually with anaesthetic drops.',
'Corrects high powers not always treatable with laser\nDoes not alter corneal shape\nPotentially reversible',
'Increased eye pressure, cataract formation, inflammation, endothelial cell loss, the need for future procedures, and rare complications such as retinal detachment in high myopes. Long-term follow-up is important.',
'Most patients see well within 1–2 days. Drops are used for several weeks. Regular follow-up checks are scheduled.',
'ICL surgery involves the cost of the implant itself; quoted individually after measurements.',
'doctor','Dr. Ritu Aurora','published',6,
'ICL Surgery in Noida | Implantable Collamer Lens | Dr. Ritu Aurora',
'ICL consultation and surgery in Noida with Dr. Ritu Aurora — a reversible vision-correction option for high powers and thin corneas.'),

(2, 'Photorefractive Keratectomy (PRK)', 'prk-noida',
'Surface laser treatment — an option when LASIK is not suitable.',
'PRK reshapes the cornea by removing the surface epithelium and applying the excimer laser directly to the corneal surface. It avoids a flap, making it an option for thinner corneas or certain surface conditions, though visual recovery is slower than LASIK.',
'Thin corneas or surface characteristics unsuitable for LASIK\nCertain occupational needs\nMild to moderate refractive error',
'Stable prescription, adequate corneal thickness for the treatment, healthy ocular surface.',
'Refraction, topography, tomography, pachymetry, ocular surface assessment.',
'The surface cells are removed, the laser reshapes the cornea, and a protective bandage contact lens is placed while the surface heals.',
'No flap\nSuitable for some patients not eligible for LASIK\nLong track record of safety',
'Slowerearly visual recovery, more postoperative discomfort in the first days, and a small risk of haze; spectacles or enhancement may occasionally be needed.',
'Functional vision typically returns within days to a week; full stabilisation takes weeks. Bandage lens removed after a few days.',
'Quoted individually after evaluation.',
'pending','Dr. Ritu Aurora','published',7,
'PRK Laser Eye Surgery Noida | Surface Laser Treatment | Dr. Ritu Aurora',
'PRK (surface laser) information with Dr. Ritu Aurora, Noida — an alternative for patients not suited to LASIK.'),

(2, 'Refractive Lens Exchange (RLE)', 'rle-noida',
'Lens-based vision correction for select patients — balanced, educational overview.',
'Refractive lens exchange removes the natural lens and replaces it with an IOL to reduce spectacle dependence, typically considered for patients with high refractive errors or early lens changes. It carries the same considerations as cataract surgery and is not universally preferable to laser correction. Suitability requires careful individual assessment.',
'High refractive error beyond laser or ICL ranges\nEarly lens changes with visual symptoms\nPresbyopic patients considering lens-based options after full counselling',
'Detailed counselling, biometry, retinal assessment, endothelial evaluation, and discussion of alternatives (glasses, contact lenses, laser, ICL).',
'As for cataract surgery: biometry, ocular surface and retinal assessment, plus endothelial cell count.',
'Identical technique to cataract surgery — the natural lens is removed by phacoemulsification and a selected IOL is implanted.',
'Corrects a wide range of refractive error in a single procedure\nPrevents future cataract in the operated eye',
'In a young eye, loss of natural lens accommodation; risks include retinal detachment (especially in high myopes), infection, and premium-lens visual phenomena. Thorough counselling is essential.',
'As for cataract surgery, with extended follow-up for younger patients.',
'Quoted individually; depends heavily on IOL selection.',
'pending','Dr. Ritu Aurora','published',8,
'Refractive Lens Exchange (RLE) Noida | Educational Overview | Dr. Ritu Aurora',
'RLE explained by Dr. Ritu Aurora — lens-based vision correction, indications, risks and alternatives at Vision Plus Eye Centre Noida.'),

(2, 'Astigmatism Correction', 'astigmatism-correction-noida',
'Toric IOLs, laser options and optical correction for cylindrical power — matched to your eyes and lifestyle.',
'Astigmatism is an irregular curvature of the cornea or lens causing blurred or distorted vision at all distances. It can be corrected with cylindrical spectacles, toric contact lenses, toric intraocular lenses at cataract surgery, or laser vision correction in suitable eyes.',
'Blurred or distorted vision at all distances\nEyestrain or headaches\nSquinting\nGhosting or shadowing of images',
'Clinically significant astigmatism confirmed by refraction and corneal measurements; patient preference for reduced spectacle dependence.',
'Refraction\nCorneal topography/tomography\nBiometry if cataract surgery is planned\nTear film assessment for contact lens or laser evaluation',
'Options include: updated cylindrical spectacles; toric soft or rigid contact lenses; toric IOL implantation during cataract surgery; LASIK/PRK for suitable corneas. Each option is matched to the individual eye.',
'Clearer, more comfortable vision at all distances\nReduced dependence on spectacles where surgical options are chosen\nToric IOL can neutralise corneal astigmatism at the time of cataract surgery',
'Surgical options carry their respective procedure risks; residual astigmatism is possible and may require enhancement or spectacles.',
'Recovery depends on the chosen option — spectacles and contact lenses need no recovery; laser and IOL options follow the parent procedure.',
'Depends on the correction method selected; estimates provided after evaluation.',
'doctor','Dr. Ritu Aurora','published',9,
'Astigmatism Correction in Noida | Toric IOL & Laser Options | Dr. Ritu Aurora',
'Astigmatism correction in Noida — toric IOL, LASIK and optical options explained by Dr. Ritu Aurora, Vision Plus Eye Centre.'),

(3, 'Comprehensive Eye Check-Up', 'comprehensive-eye-checkup-noida',
'A complete, unhurried eye examination — vision, refraction, eye pressure and retinal health.',
'A comprehensive eye examination assesses vision, refractive error, eye pressure and the health of the front and back of the eye. Many eye conditions develop silently, so periodic examination is recommended even without symptoms — especially after 40 years of age and for people with diabetes, high blood pressure or a family history of eye disease.',
'None required — examination is preventive as well as diagnostic.',
'Everyone; especially adults over 40, people with diabetes or hypertension, spectacle wearers, and anyone with new visual symptoms.',
'Visual acuity testing\nRefraction (spectacle power)\nSlit-lamp examination of the eyelids, cornea and lens\nIntraocular pressure measurement\nDilated fundus evaluation when indicated\nOCT or additional imaging where clinically useful',
'A step-by-step consultation with the ophthalmologist, typically 30–60 minutes; dilation may temporarily blur near vision for a few hours.',
'Early detection of cataract, glaucoma, retinal and corneal disease\nUpdated spectacle prescription\nPersonalised advice on eye health and follow-up intervals',
'None — non-invasive. Temporary blur after dilation affects driving for a few hours.',
'Immediate — normal activities resume straight away (avoid driving until dilation wears off).',
'Consultation fees are modest; quoted at the clinic.',
'doctor','Dr. Ritu Aurora','published',10,
'Comprehensive Eye Check-Up in Noida | Dr. Ritu Aurora',
'Complete eye examination in Noida with Dr. Ritu Aurora — refraction, eye pressure, dilated retinal evaluation at Vision Plus Eye Centre.'),

(3, 'Presbyopia Assessment', 'presbyopia-assessment-noida',
'Age-related near-vision change — honest guidance on reading glasses, multifocal options and lens-based solutions.',
'Presbyopia is the gradual loss of near focusing ability that occurs with age, typically from the early-to-mid forties. It is corrected with reading glasses, bifocals or progressive spectacles, multifocal contact lenses, or — in selected patients — surgical options such as multifocal/EDOF IOLs. Every option involves trade-offs that should be understood before deciding.',
'Holding reading material at arm''s length\nEyestrain or headaches with near work\nNeed for brighter light to read\nDifficulty switching between distances',
'Adults with symptomatic near-vision difficulty who wish to understand all available options.',
'Refraction at distance and near\nAssessment of ocular dominance and visual priorities\nOcular surface and retinal evaluation\nWhere surgery is considered: biometry and detailed counselling about trade-offs',
'Non-surgical options: reading glasses, progressives, contact lenses. Surgical options (in suitable patients): presbyopia-correcting IOLs at the time of cataract surgery, or refractive lens exchange after thorough counselling.',
'Clear, comfortable near vision matched to lifestyle\nInformed choice between simple and premium solutions',
'Premium surgical options may cause glare/halos and do not suit every patient; spectacles remain the safest first-line option for many.',
'Optical correction: immediate. Surgical options follow the parent procedure.',
'Spectacles and lenses are low-cost; surgical options quoted individually.',
'doctor','Dr. Ritu Aurora','published',11,
'Presbyopia Treatment in Noida | Near Vision Solutions | Dr. Ritu Aurora',
'Presbyopia assessment in Noida with Dr. Ritu Aurora — reading glasses, progressive lenses and surgical options explained honestly.'),

(3, 'Cataract Second Opinion', 'cataract-second-opinion-noida',
'Independent, unhurried guidance on cataract surgery timing, lens options and surgical planning.',
'If you have been advised cataract surgery and would like another perspective, a second-opinion consultation offers a fresh, detailed evaluation. Dr. Aurora will review your examination findings, discuss whether surgery is indicated, appropriate timing, lens options and any relevant eye conditions — without pressure or obligation. A second opinion does not promise a different outcome, but it can help you make a confident, informed decision.',
'Uncertainty about whether surgery is needed\nQuestions about timing or lens choice\nComplicated eye history or previous eye surgery\nDesire for confirmation before proceeding',
'Anyone advised cataract surgery who seeks additional guidance.',
'Repeat refraction and slit-lamp assessment\nReview of previous biometry and reports where available\nRetinal evaluation\nDiscussion of options, risks and alternatives',
'A detailed consultation and examination, followed by a clear explanation of findings and recommendations in plain language.',
'Clarity on diagnosis and options\nConfidence in the decision, whichever direction you choose\nTransparent discussion of risks and realistic outcomes',
'None specific to the consultation itself.',
'Not applicable.',
'Standard consultation fee applies.',
'doctor','Dr. Ritu Aurora','published',12,
'Cataract Second Opinion in Noida | Dr. Ritu Aurora',
'Considering cataract surgery? Get an independent second opinion from Dr. Ritu Aurora at Vision Plus Eye Centre, Noida — timing, lens options and planning.');

-- ============ CONDITION CATEGORIES ============
INSERT INTO condition_categories (id, name, slug, sort_order) VALUES
(1, 'Cataract', 'cataract', 1),
(2, 'Refractive Errors', 'refractive-errors', 2),
(3, 'Eye Surface & Comfort', 'eye-surface', 3);

-- ============ EYE CONDITIONS ============
INSERT INTO eye_conditions (category_id, title, slug, summary, description, symptoms, causes, risk_factors, diagnosis, treatment_options, complications, when_to_seek, prevention, medical_reviewer, status, sort_order, meta_title, meta_description) VALUES
(1,'Cataract','cataract',
'Clouding of the natural lens — the most common treatable cause of vision loss with age.',
'A cataract is a gradual clouding of the eye''s natural lens. Most cataracts are age-related, but they can also result from injury, certain medications, diabetes or be present from birth. Vision becomes progressively blurry, but surgery — among the most successful procedures in modern medicine — can restore clarity for most patients.',
'Painless blurred or cloudy vision\nGlare and halos around lights\nFading or yellowing of colours\nFrequent spectacle changes\nPoor night vision',
'Ageing of the lens proteins\nUV light exposure\nDiabetes\nLong-term steroid use\nEye injury or inflammation\nSmoking',
'Increasing age\nDiabetes\nSmoking\nExcess UV exposure\nFamily history',
'Slit-lamp examination confirms the type and severity of cataract. Biometry measures the eye for IOL power; retinal evaluation excludes other causes of visual loss.',
'No treatment is required while vision is satisfactory. When visual difficulty affects daily life, micro-incision cataract surgery with IOL implantation is the definitive treatment. Glasses may help early on.',
'Untreated advanced cataract can lead to significant visual disability and, rarely, lens-induced inflammation or glaucoma. Surgery in very dense cataracts is technically more demanding.',
'See an ophthalmologist if vision blurs, glare increases or daily activities become difficult. Regular examination is advised after 50.',
'UV-protective sunglasses\nGood diabetes control\nAvoid smoking\nRegular eye examinations',
'Dr. Ritu Aurora','published',1,'Cataract: Symptoms, Causes & Treatment | Dr. Ritu Aurora','Learn about cataract causes, symptoms and surgery options with Dr. Ritu Aurora, Vision Plus Eye Centre Noida.'),

(1,'Posterior Subcapsular Cataract','posterior-subcapsular-cataract',
'A fast-developing cataract at the back of the lens that causes glare and near-vision difficulty.',
'A posterior subcapsular cataract (PSC) forms at the back surface of the lens, right in the path of light entering the eye. It often progresses faster than age-related nuclear cataract and causes prominent glare and difficulty with near tasks even when distance vision seems acceptable.',
'Glare in sunlight or from headlights\nDifficulty reading\nHalos around lights\nRapidly changing vision',
'Ageing\nProlonged corticosteroid use\nDiabetes\nEye inflammation or injury\nRadiation exposure',
'Steroid use (including long-term topical, oral or inhalational)\nDiabetes\nAge',
'Slit-lamp examination shows the plaque-like opacity at the posterior capsule. Glare testing may quantify disability.',
'As for cataract: update spectacles while vision is adequate; phacoemulsification with IOL implantation when visual symptoms interfere with daily life.',
'Surgery may be needed at a relatively earlier stage because of glare symptoms.',
'Seek review if glare or reading difficulty is limiting activities, particularly if you use steroids or have diabetes.',
'Judicious steroid use under medical supervision\nDiabetes control\nSunglasses outdoors',
'Dr. Ritu Aurora','published',2,'Posterior Subcapsular Cataract | Dr. Ritu Aurora','PSC cataract symptoms, steroid-related risk and treatment by Dr. Ritu Aurora, Noida.'),

(2,'Myopia (Nearsightedness)','myopia',
'Difficulty seeing distant objects clearly — managed with glasses, contact lenses or vision correction surgery.',
'Myopia, or nearsightedness, is a refractive error in which the eye focuses light in front of the retina, making distant objects blurry while near objects remain clear. It typically begins in childhood and may progress until the late teens or early twenties.',
'Blurry distance vision\nSquinting to see far objects\nEye strain or headaches\nDifficulty with road signs or classroom boards',
'Eyeball slightly longer than normal, or cornea too curved\nFamily history\nProlonged near work and limited outdoor time in childhood (association reported)',
'Family history of myopia\nIntensive near work\nLack of outdoor activity in children',
'Refraction determines the degree of myopia. In adults considering spectacle independence, corneal mapping and thickness measurements assess laser or ICL suitability.',
'Glasses and contact lenses correct myopia safely. For suitable adults (stable prescription, adequate cornea), LASIK, PRK, SMILE or ICL can reduce or eliminate dependence on spectacles. High myopes need regular retinal checks.',
'High myopia increases risk of retinal detachment, myopic macular degeneration and glaucoma. Regular dilated retinal examination is important.',
'See an eye specialist for any sudden increase in floaters, flashes of light or a curtain-like shadow — these may signal retinal problems.',
'Outdoor time in children may help slow onset\nRegular eye examinations\nAvoid excessive unbroken near work',
'Dr. Ritu Aurora','published',3,'Myopia: Causes, Correction & Surgery Options | Dr. Ritu Aurora','Myopia explained — glasses, LASIK, SMILE and ICL options with Dr. Ritu Aurora, Vision Plus Eye Centre Noida.'),

(2,'Hyperopia (Farsightedness)','hyperopia',
'Difficulty focusing on near objects, sometimes with eyestrain and headaches.',
'Hyperopia is a refractive error in which light focuses behind the retina. Younger eyes often compensate by focusing effort, but this can cause eyestrain; with age, near vision blurs and both distances may become affected.',
'Eyestrain or headaches with reading\nBlurry near vision (worse with age)\nOccasional distance blur in higher degrees\nSquinting',
'Eyeball shorter than average or cornea too flat\nFamily history',
'Family history\nAge (compensation reduces over time)',
'Refraction (often with drops in children to relax focusing), plus ocular health examination.',
'Spectacles or contact lenses. Laser vision correction or refractive lens exchange may suit selected adults after full evaluation.',
'Uncorrected significant hyperopia in children can contribute to lazy eye or squint and needs prompt attention.',
'Children with squint, an obviously turned eye or reading difficulty should be examined early.',
'Routine childhood eye screening\nRegular adult examinations',
'Dr. Ritu Aurora','published',4,'Hyperopia (Farsightedness) | Dr. Ritu Aurora','Hyperopia symptoms and correction options explained by Dr. Ritu Aurora, Noida eye specialist.'),

(2,'Astigmatism','astigmatism',
'Corneal irregularity causing blurred, distorted or double vision at all distances.',
'Astigmatism results from an uneven curvature of the cornea or lens, so light focuses at multiple points rather than one. It commonly occurs together with myopia or hyperopia and causes distorted or shadowed images at all distances.',
'Blurred or distorted vision at all distances\nEyestrain\nHeadaches after reading or screen use\nNight-driving difficulty',
'Naturally irregular corneal or lens curvature\nCan change after eye injury or surgery\nKeratoconus (progressive corneal thinning)',
'Family history\nCorneal conditions such as keratoconus\nPrevious eye surgery or injury',
'Refraction and corneal topography/tomography map the corneal shape and quantify astigmatism.',
'Cylindrical spectacles, toric contact lenses, toric IOLs at cataract surgery, or laser vision correction in suitable corneas. Irregular astigmatism (e.g., keratoconus) requires specialist management including cross-linking where indicated.',
'Uncorrected astigmatism causes persistent eyestrain. Progressive irregular astigmatism may indicate keratoconus, which can worsen without treatment.',
'See an ophthalmologist if distortion is increasing or spectacles no longer give clear vision.',
'Regular examinations\nProtective eyewear for sports to prevent corneal injury',
'Dr. Ritu Aurora','published',5,'Astigmatism: Symptoms & Treatment | Dr. Ritu Aurora','Astigmatism causes, toric lens and laser correction options with Dr. Ritu Aurora, Vision Plus Eye Centre Noida.'),

(2,'Presbyopia','presbyopia',
'Age-related loss of near focus — reading glasses and modern lens options explained.',
'Presbyopia is the natural, gradual stiffening of the lens with age that reduces the eye''s ability to focus on near objects, usually becoming noticeable in the early-to-mid forties. It affects everyone eventually and is corrected with reading glasses, progressives, contact lenses or — in selected patients — surgical options.',
'Holding text at arm''s length\nEyestrain with near work\nNeed for brighter light\nDifficulty switching focus distances',
'Age-related loss of lens elasticity and focusing muscle efficiency',
'Age (typically 40+)',
'Refraction at near and distance, assessment of visual priorities and ocular health.',
'Reading glasses, bifocals or progressive spectacles (first-line, low-risk)\nMultifocal contact lenses\nMultifocal/EDOF IOLs (usually at cataract surgery)\nRefractive lens exchange after thorough counselling\nMonovision strategies in suitable patients',
'No serious complications from the condition itself; premium surgical options carry the risks of the parent procedure and visual trade-offs.',
'Consult when near tasks become uncomfortable — earlier review if symptoms begin before 40 (may indicate other issues).',
'No prevention exists; early adoption of appropriate correction reduces eyestrain.',
'Dr. Ritu Aurora','published',6,'Presbyopia (Near Vision After 40) | Dr. Ritu Aurora','Presbyopia solutions — reading glasses to premium lenses — explained by Dr. Ritu Aurora, Noida.'),

(2,'High Refractive Error','high-refractive-error',
'Very high spectacle powers — special considerations for safety, retina health and correction options.',
'High myopia or hyperopia (typically above ±6 dioptres) requires more than stronger glasses: it raises considerations for retinal health, lens thickness, surgical options and enhancement stability. Patients with high powers benefit from a tailored evaluation that weighs LASIK, PRK, ICL and lens-based options against corneal safety.',
'Very thick spectacles\nSmall perceived image size with high hyperopia\nLarge perceived minification with high myopia\nReduced field with strong lenses',
'Longer (myopic) or shorter (hyperopic) eyeball\nGenetic factors',
'Family history of high refractive error\nAssociated conditions (e.g., keratoconus, Marfan syndrome in some cases)',
'Full refraction, dilated retinal examination, corneal tomography and pachymetry, anterior chamber depth and endothelial counts where ICL is considered.',
'High-index spectacles and contact lenses; ICL for many high myopes; LASIK/PRK within safe tissue limits; refractive lens exchange in selected cases after counselling. High myopes need periodic retinal monitoring.',
'Retinal detachment, myopic macular degeneration, glaucoma and early cataract risks increase with high myopia.',
'Any new floaters, flashes or visual field shadow warrants urgent retinal assessment.',
'Regular dilated retinal checks\nProtective eyewear\nPrompt review of new symptoms',
'Dr. Ritu Aurora','published',7,'High Myopia & Refractive Error Management | Dr. Ritu Aurora','High spectacle powers — ICL, LASIK and retinal care guidance by Dr. Ritu Aurora, Noida.'),

(2,'Anisometropia','anisometropia',
'A significant difference in power between the two eyes — affecting comfort, depth perception and amblyopia risk in children.',
'Anisometropia is a marked difference in refractive error between the eyes. In children it is a leading cause of lazy eye (amblyopia); in adults it can cause eyestrain, double vision or difficulty fusing images, especially with spectacles.',
'Eyestrain or headaches\nPoor depth perception\nAmblyopia in children\nDifficulty tolerating spectacles',
'Natural unequal eye growth\nAfter cataract surgery or refractive surgery in one eye\nTrauma or disease affecting one eye',
'Childhood onset\nFamily history of refractive errors\nUnilateral eye conditions',
'Refraction of each eye separately, amblyopia assessment in children, and evaluation of spectacle tolerance. Contact lens trial may be recommended.',
'Spectacles (carefully prescribed), contact lenses (often better tolerated), and treatment of associated amblyopia in children with patching/therapy. Refractive surgery may help selected adults.',
'Untreated childhood anisometropia can cause permanent amblyopia. Adults may struggle with spectacle-induced image size differences (aniseikonia).',
'Children should be screened, especially with a family history or squint; adults with new imbalance after surgery need review.',
'Childhood vision screening\nRegular examinations',
'Dr. Ritu Aurora','published',8,'Anisometropia: Unequal Eye Power | Dr. Ritu Aurora','Unequal eye power in children and adults — amblyopia risk and options, Dr. Ritu Aurora, Noida.'),

(3,'Dry Eye Disease','dry-eye',
'Burning, gritty, watery eyes — common, chronic and very treatable.',
'Dry eye disease occurs when tears are insufficient or evaporate too quickly, causing discomfort, fluctuating vision and, at times, excessive watering. Screen use, air conditioning, contact lenses, ageing, hormonal changes and some medications contribute. Though chronic, it responds well to structured treatment.',
'Burning, gritty or sandy sensation\nRedness\nExcess watering (reflex tearing)\nFluctuating vision, worse late in the day\nStringy discharge',
'Tear film instability\nMeibomian gland dysfunction\nReduced tear production with age\nAutoimmune conditions (e.g., Sjögren''s)\nMedications (antihistamines, some antidepressants)\nScreen use and reduced blinking',
'Age over 50 (more common in women)\nContact lens wear\nProlonged screen time\nLASIK or refractive considerations\nAutoimmune disease',
'Symptom review, slit-lamp examination, tear film break-up time, staining, and meibomian gland assessment. Ocular surface evaluation is also essential before refractive surgery.',
'Lubricating drops and gels\nWarm compresses and lid hygiene for meibomian dysfunction\nTreating contributing eyelid disease (blepharitis)\nPunctal plugs or prescription therapy in selected cases\nLifestyle changes: screen breaks, humidification, hydration',
'Persistent untreated dry eye can damage the ocular surface and affect outcomes of cataract or refractive surgery.',
'See a specialist if symptoms persist despite lubricants, or before planning vision-correction surgery.',
'20-20-20 screen breaks\nAvoid direct fan/AC airflow to eyes\nStay hydrated\nOmega-3-rich diet may help some patients',
'Dr. Ritu Aurora','published',9,'Dry Eye Disease: Symptoms & Treatment | Dr. Ritu Aurora','Dry eye treatment in Noida — burning, gritty, watery eyes evaluated by Dr. Ritu Aurora, Vision Plus Eye Centre.'),

(3,'Keratoconus','keratoconus',
'Progressive corneal thinning that distorts vision — early detection and cross-linking can halt progression.',
'Keratoconus is a progressive thinning and outward bulging of the cornea into a cone shape, causing increasing irregular astigmatism and blurred vision. It usually begins in the teens or twenties. Corneal collagen cross-linking can slow or stop progression when performed early, making early diagnosis important.',
'Progressively blurrier, distorted vision\nFrequent spectacle changes\nGlare and halos\nGhosting of images\nEye rubbing habit',
'Weakening of corneal collagen structure\nGenetic predisposition\nAssociated eye rubbing and allergies',
'Family history\nVigorous eye rubbing\nAtopy (allergy, eczema, asthma)\nYoung age at onset',
'Corneal topography and tomography detect early changes; serial scans monitor progression. Refraction quantifies visual impact.',
'Spectacles in early disease\nSpecialty contact lenses (rigid/scleral) for irregular astigmatism\nCorneal collagen cross-linking to halt progression\nIntacs or keratoplasty in advanced cases\nCaution: standard LASIK is contraindicated in keratoconus',
'Progression to significant visual disability if untreated; hydrops (sudden corneal swelling) in advanced cases; LASIK in undiagnosed keratoconus can be visually devastating.',
'Teenagers and young adults with rapidly changing spectacle power or increasing astigmatism should be screened promptly. Never ignore strong eye rubbing.',
'Allergy control to reduce eye rubbing\nAvoid vigorous eye rubbing\nRegular topography in at-risk patients',
'Dr. Ritu Aurora','published',10,'Keratoconus: Early Detection & Cross-Linking | Dr. Ritu Aurora','Keratoconus screening and cross-linking guidance by Dr. Ritu Aurora, Vision Plus Eye Centre Noida.'),

(1,'Posterior Capsule Opacification','posterior-capsule-opacification',
'Clouding behind the IOL months or years after cataract surgery — a quick laser restores clarity.',
'Posterior capsule opacification (PCO), sometimes called a "secondary cataract", is a clouding of the membrane that holds the IOL after cataract surgery. It can develop months to years later and causes gradual blurring similar to the original cataract. A brief, painless YAG laser capsulotomy clears it in minutes.',
'Gradual painless blurring after previously clear cataract surgery\nGlare and halos\nReduced contrast',
'Migration and proliferation of lens cells left after surgery',
'Longer time since surgery\nCertain IOL types\nYounger age at original surgery',
'Slit-lamp examination confirms the cloudy membrane behind the IOL.',
'YAG laser capsulotomy — a painless outpatient laser procedure taking a few minutes, opening a clear window in the membrane.',
'Rarely, IOL displacement or retinal detachment (small increased risk in high myopes) after YAG; transient floaters are common and usually settle.',
'If vision blurs months or years after successful cataract surgery, arrange review — PCO is easily treatable.',
'No proven prevention; modern IOL designs reduce its likelihood.',
'Dr. Ritu Aurora','published',11,'PCO ("Secondary Cataract") After Surgery | Dr. Ritu Aurora','Cloudy vision after cataract surgery? PCO explained by Dr. Ritu Aurora — simple YAG laser treatment, Noida.'),

(3,'Eye Allergies','eye-allergies',
'Itchy, red, watery eyes — common seasonal and perennial allergy management.',
'Allergic conjunctivitis causes itchy, red, watery eyes and is often seasonal (pollen) or perennial (dust mites, pet dander). It frequently accompanies nasal allergy and is aggravated by eye rubbing — which also raises keratoconus risk in young patients.',
'Intense itching (hallmark symptom)\nRedness and watering\nStringy mucus discharge\nSwollen eyelids\nSeasonal pattern',
'Allergen exposure on the ocular surface\nHistamine-mediated inflammation\nEye rubbing perpetuates the cycle',
'Family history of allergy\nSeasonal pollen exposure\nDust, mould, pet exposure\nContact lens wear (giant papillary conjunctivitis)',
'Clinical examination; allergy history; ruling out infective conjunctivitis and dry eye, which can mimic or coexist.',
'Allergen avoidance where possible\nCold compresses\nAnti-allergy drops (antihistamine/mast-cell stabilisers) prescribed by the doctor\nLubricants\nAvoid eye rubbing\nImmunotherapy referral for severe systemic allergy',
'Chronic rubbing may worsen keratoconus in predisposed young patients; severe untreated allergy can affect the corneal surface.',
'See a doctor if symptoms persist, vision is affected, or there is pain or light sensitivity (which suggest other diagnoses).',
'Avoid eye rubbing\nWash hands and face after outdoor exposure\nKeep bedding dust-free\nUse prescribed drops rather than overused decongestant drops',
'Dr. Ritu Aurora','published',12,'Eye Allergies: Itchy Red Eyes Treatment | Dr. Ritu Aurora','Eye allergy care in Noida — itchy, red, watery eyes treated by Dr. Ritu Aurora, Vision Plus Eye Centre.');

-- ============ BLOG CATEGORIES ============
INSERT INTO blog_categories (id, name, slug) VALUES
(1,'Cataract','cataract'),(2,'Refractive Surgery','refractive-surgery'),(3,'Eye Health','eye-health');

-- ============ BLOG POSTS ============
INSERT INTO blog_posts (category_id, title, slug, excerpt, body, author, medical_reviewer, status, published_at, meta_title, meta_description) VALUES
(1,'How Do You Know If Cataract Surgery Is Needed?','when-is-cataract-surgery-needed',
'Cataract surgery is not decided by the cataract alone — it is decided by how much your vision affects your daily life.',
'Many people are told they have a cataract during a routine examination and immediately wonder whether surgery is needed. The honest answer is: not always, and not immediately.

A cataract is clouding of the natural lens inside the eye. It usually develops slowly, and in its early stages, a change of spectacles or brighter lighting may be all that is needed. Surgery becomes worth considering when the cataract begins to interfere with things you need and want to do — reading comfortably, recognising faces, driving (especially at night because of glare), watching television, or pursuing hobbies.

Some questions worth asking yourself:

- Can I read the newspaper or my phone comfortably with my current spectacles?
- Do headlights or sunlight cause disabling glare?
- Have I had to change my spectacle prescription repeatedly in a short time?
- Am I finding it harder to do my work or enjoy my usual activities?

There is no benefit to "waiting until the cataract is ripe" in modern surgery. Equally, there is no need to rush if your vision is comfortable. Certain situations, however, do call for earlier attention: if the cataract is very dense, if it is preventing examination or treatment of the retina, or if it is causing raised eye pressure.

The right way to decide is a detailed consultation. Your ophthalmologist will assess the cataract, check the health of the rest of the eye, and discuss how much the visual difficulty actually affects you. The decision should be shared — made together, with clear information about benefits, risks and alternatives.

If you have been advised surgery and feel unsure, a second opinion consultation can help you decide with confidence.',
'Dr. Ritu Aurora','Dr. Ritu Aurora','published',NOW(),'When Is Cataract Surgery Needed? | Dr. Ritu Aurora','Signs that cataract surgery may be needed — glare, blurry vision, daily life impact — explained by Dr. Ritu Aurora, Noida.'),

(1,'Which Lens Is Suitable After Cataract Surgery?','which-iol-is-best',
'Monofocal, toric, multifocal or EDOF — how lens choice is matched to your eyes and lifestyle.',
'One of the most common questions before cataract surgery is: "Which lens will be put in my eye?" The answer is individual, because there is no single lens that is best for everyone.

Here is a simple guide to the main options:

**Monofocal lenses** provide sharp focus at one distance — usually far. Most patients will need reading glasses for near work. Monofocals are dependable and suit nearly every eye.

**Toric lenses** correct corneal astigmatism in addition to the cataract. If you have significant cylindrical power, a toric lens can give clearer vision without spectacles than a standard lens.

**Multifocal and EDOF lenses** aim to reduce dependence on spectacles for both distance and near. They are appealing, but they are not suitable for every eye: conditions affecting the retina or cornea, certain measurements, and lifestyle factors (such as frequent night driving) all matter. Some patients notice glare or halos, and reading spectacles may still be needed for fine print.

The choice depends on measurements taken before surgery — the length of your eye, the curvature of your cornea, and the health of your retina — combined with honest discussion about what you do every day. Someone who drives at night regularly may be a poor candidate for a multifocal lens; someone who reads extensively and wants spectacle independence at both distances may value one highly.

Cost also differs, and it is worth understanding that a premium lens does not guarantee spectacle freedom. Your surgeon''s job is to explain the trade-offs clearly, not to sell a lens. A good consultation ends with you understanding what each option offers, what it may not, and why a particular lens is — or is not — recommended for your eyes.',
'Dr. Ritu Aurora','Dr. Ritu Aurora','published',NOW(),'Which Lens Is Best After Cataract Surgery? | Dr. Ritu Aurora','Monofocal vs toric vs multifocal IOL explained by Dr. Ritu Aurora — how lens choice is individualised, Noida.'),

(2,'LASIK vs ICL: What Is the Difference?','lasik-vs-icl',
'Both can reduce dependence on spectacles, but they work in completely different ways and suit different eyes.',
'LASIK and ICL are both popular options for spectacle independence, and patients often ask which one is "better". The truthful answer is that they are different procedures for different situations.

LASIK reshapes the cornea with a laser. It is a surface procedure — nothing is implanted in the eye. It works well for mild to moderate refractive errors with adequate corneal thickness and a healthy corneal shape. Recovery is famously fast, with most patients seeing well within a day or two.

ICL (Implantable Collamer Lens) places a thin lens inside the eye, behind the iris. No corneal tissue is removed. It is often the preferred option for higher refractive errors, thinner corneas, or corneal shapes that make laser treatment less advisable. Unlike laser procedures, an ICL is potentially reversible.

The decision rests on measurements, not preference alone: corneal thickness and shape, the degree of refractive error, anterior chamber depth and the health of the eye''s internal structures all guide the recommendation. Age and prescription stability matter for both.

Both procedures have real risks, and both can leave a small number of patients needing enhancement or spectacles for some tasks. A thorough work-up — which may take one or two visits — exists precisely to determine which option your eye can safely support, or whether spectacles remain the wisest choice. An honest consultation will sometimes conclude that you are not a candidate for either, and that answer is part of good medicine.',
'Dr. Ritu Aurora','Dr. Ritu Aurora','published',NOW(),'LASIK vs ICL: Key Differences | Dr. Ritu Aurora','LASIK vs ICL compared — how corneal laser and implantable lens options differ, by Dr. Ritu Aurora, Noida.'),

(1,'Can Cataract Surgery Reduce Dependence on Glasses?','cataract-surgery-and-glasses',
'Often, yes — but the degree of spectacle freedom depends on the lens chosen and the health of your eye.',
'Many patients ask whether they will still need glasses after cataract surgery. The honest answer: it depends on the intraocular lens selected and on your eye itself.

With a standard monofocal lens set for distance, most patients see clearly far away without glasses but need reading glasses for near tasks. This is the most predictable outcome and suits almost every eye.

Toric lenses go further for patients with corneal astigmatism, providing clearer uncorrected vision by addressing cylindrical power as well.

Multifocal and EDOF lenses are designed to provide functional vision at more than one distance, and well-selected patients can enjoy substantial spectacle independence. However, they are not appropriate for every eye. Retinal conditions, corneal disease, previous eye surgery, glare sensitivity or particular measurements may make a premium lens a poor choice. Even in ideal candidates, some patients still prefer glasses for prolonged reading or driving at night.

It is also important to understand that no lens restores the flexible focusing ability of a young eye, and individual healing varies. The goal of the preoperative discussion is to match expectations with what your eye can realistically achieve — and for some patients, the wisest plan is the simplest lens with the most predictable result.

During your consultation, we discuss your daily activities, your tolerance for visual trade-offs, and the measurements of your eye before any recommendation is made. Spectacle independence is a possibility for many, but an honest discussion of what matters most to you always comes first.',
'Dr. Ritu Aurora','Dr. Ritu Aurora','published',NOW(),'Cataract Surgery & Glasses: What to Expect | Dr. Ritu Aurora','Will you need glasses after cataract surgery? Honest expectations about IOL choice, by Dr. Ritu Aurora, Noida.'),

(2,'Why an Eye Examination Matters Before Refractive Surgery','why-eye-exam-before-lasik',
'The measurements taken before LASIK or ICL protect you — here is what we look for and why.',
'Refractive surgery begins long before the laser does. The evaluation that decides whether LASIK, PRK, SMILE or ICL is safe for you is one of the most important parts of the entire process — and sometimes its most valuable outcome is the decision *not* to operate.

Here is what a thorough work-up examines and why each item matters:

**Corneal thickness (pachymetry):** laser procedures remove tissue. If the cornea is too thin, removal could weaken it structurally. This single measurement excludes many candidates.

**Corneal shape (topography and tomography):** these scans map the cornea''s curvature and internal structure in detail. Early keratoconus — often invisible in a routine examination — can be detected here, and laser surgery in an eye with keratoconus can cause serious visual deterioration.

**Refraction stability:** operating on a prescription that is still changing is a recipe for regression. We look for stability, typically over the previous year.

**Tear film and ocular surface:** dry eye is common after laser procedures, and a pre-existing surface problem must be treated first. A healthy tear film also makes measurements more accurate.

**Pupil size, retinal health and eye pressure:** larger pupils may increase night-time visual symptoms after laser surgery; retinal problems (especially in high myopes) may need attention before any elective procedure; and eye pressure is screened to exclude glaucoma.

**Anterior chamber depth and endothelial cell count (for ICL):** the space in front of the natural lens must be adequate, and the cornea''s inner cell layer must be healthy enough for an implant.

These measurements take time — expect one or two visits. If your evaluation concludes that surgery is not advisable, that is not a disappointment; it is the system working exactly as it should. The safest refractive surgery is the one performed on the right eye, for the right reason, after the right measurements.',
'Dr. Ritu Aurora','Dr. Ritu Aurora','published',NOW(),'Why Eye Tests Before LASIK Matter | Dr. Ritu Aurora','Corneal mapping, thickness and retinal checks before LASIK/ICL — why the work-up protects you, by Dr. Ritu Aurora.'),

(3,'Understanding Astigmatism: More Than "Cylindrical Power"','understanding-astigmatism',
'Why astigmatism blurs at all distances and the modern ways it is corrected.',
'If your spectacle prescription includes a "CYL" or "AXIS" value, you have astigmatism. It is not a disease and not a weakness — it is simply a difference in curvature of the cornea (occasionally the lens), causing light to focus at more than one point.

Because no single point is sharply focused, astigmatism blurs and distorts vision at *all* distances, unlike myopia (which blurs distance) or presbyopia (which blurs near). Typical complaints include shadowing or ghosting around letters, eyestrain after reading, and difficulty driving at night.

Correction has come a long way:

**Glasses** remain the first-line, safest option, using a cylindrical lens that compensates for the uneven curvature.

**Contact lenses** for astigmatism are called toric lenses; they stay oriented in a specific axis on the eye and work well for many people.

**Cataract surgery** offers a special opportunity: a toric intraocular lens can neutralise corneal astigmatism at the same time the cloudy lens is removed, often giving clearer unaided vision than the patient had with glasses before surgery.

**Laser vision correction** reshapes the cornea directly and can correct astigmatism together with myopia or hyperopia in suitable eyes.

One caution: if your astigmatism is changing or increasing noticeably, especially in a young person, it should be investigated with corneal topography to exclude keratoconus — a progressive condition that needs early management and changes what surgery is safe.

Modern measurement tools make astigmatism correction precise and individualised. The key, as always, is matching the method to the eye in front of us.',
'Dr. Ritu Aurora','Dr. Ritu Aurora','published',NOW(),'Understanding Astigmatism | Dr. Ritu Aurora','What astigmatism really is and how toric lenses, glasses and laser correction work — Dr. Ritu Aurora, Noida.');

-- ============ FAQS ============
INSERT INTO faqs (page_type, ref_id, question, answer, sort_order, status) VALUES
('homepage',0,'How can I book an appointment with Dr. Ritu Aurora?','Use the appointment request form on this website or call the Vision Plus appointment desk at +91 8800313134. The clinic team will confirm a suitable time.',1,'published'),
('homepage',0,'Where does Dr. Ritu Aurora consult?','At Vision Plus Eye Centre — Sector 51, Noida and Noida Extension (Gaur City, Greater Noida West).',2,'published'),
('homepage',0,'What should I bring to my first consultation?','Bring your current spectacles, previous prescriptions, medical reports and a list of regular medications. If you have diabetes or hypertension, bring recent reports.',3,'published'),
('general',0,'Is cataract surgery painful?','The procedure is performed with anaesthetic drops and most patients report little or no pain. Mild grittiness for a day or two afterwards is common.',1,'published'),
('general',0,'Will I need glasses after cataract surgery?','It depends on the lens selected. Monofocal lenses usually require reading glasses; toric, multifocal and EDOF lenses may reduce spectacle dependence for suitable patients.',2,'published'),
('general',0,'Am I eligible for LASIK?','Eligibility depends on age (18+), prescription stability, corneal thickness and shape, ocular surface health and overall eye health. Only a detailed evaluation can confirm suitability.',3,'published'),
('general',0,'How long does LASIK recovery take?','Most patients return to work within 1–3 days and notice clearer vision within 24 hours, though full stabilisation takes a few weeks.',4,'published'),
('general',0,'What is the difference between LASIK and ICL?','LASIK reshapes the cornea with a laser; ICL places an implantable lens inside the eye. ICL is often preferred for higher powers or thinner corneas.',5,'published'),
('appointment',0,'Is my appointment confirmed when I submit the form?','No — the form is an enquiry. The clinic team will contact you to confirm the date and time.',1,'published'),
('appointment',0,'What are the clinic timings?','Sector 51, Noida: Mon–Sat 9:30 AM–7:30 PM, Sun 10:00 AM–4:00 PM. Noida Extension: Mon–Sat 10:00 AM–7:00 PM, Sun closed. Please confirm Dr. Aurora''s specific OPD days when booking.',2,'published');

-- ============ CLINIC LOCATIONS ============
INSERT INTO clinic_locations (name, address, phone1, phone2, email, hours_weekday, hours_sunday, map_link, doctor_availability_note, sort_order, status) VALUES
('Vision Plus Eye Centre — Sector 51, Noida','Kisan Tower, FF, SF & TF, Capt. Shashikant Sharma Marg, Hoshiarpur, Sector 51, Noida, Uttar Pradesh — 201301','+91 8800313134','+91 9717417417','wecare@visionplus.net.in','Monday–Saturday: 9:30 AM – 7:30 PM','Sunday: 10:00 AM – 4:00 PM','https://maps.google.com/?q=Vision+Plus+Eye+Centre+Sector+51+Noida','Dr. Ritu Aurora''s consultation days — please confirm when booking.',1,'published'),
('Vision Plus Eye Centre — Noida Extension','Shop No. 213 & 214, Aarza Square-2, Plot No. CS-2, Gaur City-1, Sector 4, Greater Noida West — 201309','+91 8800313134',NULL,'wecare@visionplus.net.in','Monday–Saturday: 10:00 AM – 7:00 PM','Sunday: Closed','https://maps.google.com/?q=Vision+Plus+Eye+Centre+Gaur+City','Dr. Ritu Aurora''s consultation days — please confirm when booking.',2,'published');

-- ============ WEBSITE SETTINGS ============
INSERT INTO website_settings (setting_key, setting_value) VALUES
('site_name','Dr. Ritu Aurora — Cataract & Refractive Consultant, Noida'),
('site_phone','+91 8800313134'),
('site_phone_surgery','+91 9717417417'),
('site_email','wecare@visionplus.net.in'),
('site_whatsapp','919810216679'),
('primary_color','#174783'),
('primary_dark','#103762'),
('brand_navy','#174783'),
('brand_gold','#ed741e'),
('brand_soft','#f1f6fb'),
('appointment_categories','Cataract consultation|Lens selection discussion|LASIK consultation|ICL consultation|Refractive error assessment|Comprehensive eye examination|Cataract second opinion|Other eye concern');

-- ============ NAVIGATION ============
INSERT INTO navigation_items (menu_area, label, url, sort_order, status) VALUES
('header','Home','/',1,'published'),
('header','About','/about-dr-ritu-aurora.php',2,'published'),
('header','Cataract','/treatment.php?slug=cataract-surgery-noida',3,'hidden'),
('header','Refractive Surgery','/treatment.php?slug=lasik-surgery-noida',4,'hidden'),
('header','Treatments','/treatments.php',5,'published'),
('header','Eye Conditions','/conditions.php',6,'published'),
('header','Gallery','/gallery.php',7,'published'),
('header','FAQs','/faq.php',8,'published'),
('header','Contact','/contact.php',9,'published'),
('header','Resources','/patient-resources.php',10,'hidden'),
('header','Blog','/blog.php',11,'hidden'),
('footer','About Dr. Ritu Aurora','/about-dr-ritu-aurora.php',1,'published'),
('footer','Eye Treatments','/treatments.php',2,'published'),
('footer','LASIK in Noida','/treatment.php?slug=lasik-surgery-noida',3,'hidden'),
('footer','ICL Surgery','/treatment.php?slug=icl-surgery-noida',4,'hidden'),
('footer','Eye Conditions','/conditions.php',5,'published'),
('footer','Blog & Patient Education','/blog.php',6,'published'),
('footer','Book Appointment','/appointment.php',7,'published'),
('footer','Locations','/locations.php',8,'published'),
('footer','Privacy Policy','/privacy.php',9,'published'),
('footer','Medical Disclaimer','/disclaimer.php',10,'published'),
('footer','Professional Profile','/education.php',11,'published'),
('footer','Patient Resources','/patient-resources.php',12,'published'),
('footer','Diagnostic Tests','/diagnostic-tests.php',13,'published'),
('footer','Educational Videos','/videos.php',14,'published'),
('footer','Research & Publications','/research.php',15,'published'),
('footer','Terms of Use','/terms.php',16,'published');

-- ============ SEO METADATA ============
INSERT INTO seo_metadata (page_path, meta_title, meta_description) VALUES
('/','Dr. Ritu Aurora | Ophthalmologist in Noida','Meet Dr. Ritu Aurora, ophthalmologist and Medical Director at Vision Plus Eye Centre, Noida. Request a consultation with the clinic team.'),
('/about-dr-ritu-aurora.php','About Dr. Ritu Aurora | Vision Plus Eye Centre','Learn about Dr. Ritu Aurora, ophthalmologist and Medical Director at Vision Plus Eye Centre, Noida. View her profile and request a consultation.'),
('/appointment.php','Book a Consultation | Dr. Ritu Aurora, Noida','Send a consultation request for Dr. Ritu Aurora. The clinic team will confirm location, availability and appointment details.'),
('/treatments.php','Eye-Care Information | Dr. Ritu Aurora','Explore eye-care information from Vision Plus Eye Centre. Treatment details are published after clinical review and confirmation.'),
('/conditions.php','Eye-Health Information | Dr. Ritu Aurora','Browse general eye-health information. Content is subject to medical review and is not a substitute for a personal consultation.'),
('/blog.php','Patient Education | Dr. Ritu Aurora','Read patient-education articles from Vision Plus Eye Centre after clinical review and source verification.'),
('/locations.php','Vision Plus Eye Centre Locations | Noida','View clinic locations and contact information after verification by Vision Plus Eye Centre.'),
('/contact.php','Contact Dr. Ritu Aurora | Vision Plus Eye Centre','Send a consultation enquiry for Dr. Ritu Aurora at Vision Plus Eye Centre in Noida.'),
('/education.php','Professional Profile | Dr. Ritu Aurora','View verified education and professional details for Dr. Ritu Aurora, Medical Director at Vision Plus Eye Centre.'),
('/achievements.php','Professional Recognition | Dr. Ritu Aurora','View verified awards and professional contributions associated with Dr. Ritu Aurora.'),
('/patient-resources.php','Eye-Care Resources | Vision Plus Eye Centre','General information to help patients prepare for a conversation with an eye-care professional.'),
('/diagnostic-tests.php','Eye Examination & Diagnostic Tests | Vision Plus','Learn about common eye examinations and tests a clinician may recommend.'),
('/videos.php','Eye-Care Videos | Vision Plus Eye Centre','Clinic-approved eye-care videos will be listed after review.'),
('/research.php','Research & Contributions | Dr. Ritu Aurora','Verified professional contributions associated with Dr. Ritu Aurora.'),
('/terms.php','Website Terms | Vision Plus Eye Centre','Terms for using the Vision Plus Eye Centre information website.'),
('/gallery.php','Clinic Gallery | Vision Plus Eye Centre','See Dr. Ritu Aurora and eye examinations at Vision Plus Eye Centre.'),
('/faq.php','FAQs | Dr. Ritu Aurora, Vision Plus Eye Centre','Answers to common questions about consultations, clinic details and appointment requests.'),
('/privacy.php','Privacy Policy | Vision Plus Eye Centre','How Vision Plus Eye Centre handles information submitted through this website.'),
('/disclaimer.php','Medical Disclaimer | Dr. Ritu Aurora','Eye-health information on this site is educational and does not replace a personal consultation.'),
('/book-appointment','Book a Consultation | Dr. Ritu Aurora, Noida','Send a consultation request for Dr. Ritu Aurora. The clinic team will confirm location, availability and appointment details.'),
('/about-dr-ritu-aurora','About Dr. Ritu Aurora | Vision Plus Eye Centre','Learn about Dr. Ritu Aurora, ophthalmologist and Medical Director at Vision Plus Eye Centre, Noida. View her profile and request a consultation.'),
('/treatments','Eye-Care Information | Dr. Ritu Aurora','Explore eye-care information from Vision Plus Eye Centre. Treatment details are published after clinical review and confirmation.'),
('/eye-conditions','Eye-Health Information | Dr. Ritu Aurora','Browse general eye-health information. Content is subject to medical review and is not a substitute for a personal consultation.'),
('/diagnostics','Eye Examination & Diagnostic Tests | Vision Plus','Learn about common eye examinations and tests a clinician may recommend.'),
('/patient-resources','Eye-Care Resources | Vision Plus Eye Centre','General information to help patients prepare for a conversation with an eye-care professional.'),
('/research','Research & Contributions | Dr. Ritu Aurora','Verified professional contributions associated with Dr. Ritu Aurora.'),
('/achievements','Professional Recognition | Dr. Ritu Aurora','View verified awards and professional contributions associated with Dr. Ritu Aurora.'),
('/blog','Patient Education | Dr. Ritu Aurora','Read patient-education articles from Vision Plus Eye Centre after clinical review and source verification.'),
('/media-gallery','Clinic Gallery | Vision Plus Eye Centre','See Dr. Ritu Aurora and eye examinations at Vision Plus Eye Centre.'),
('/qualifications','Professional Profile | Dr. Ritu Aurora','View verified education and professional details for Dr. Ritu Aurora, Medical Director at Vision Plus Eye Centre.');

-- ============ VERIFICATION RECORDS ============
INSERT INTO verification_records (entity_type, entity_id, item, source, source_url, verified_date, confidence, approved_wording, publication_status, notes) VALUES
('doctor',1,'M.S. Ophthalmology','Vision Plus Eye Centre doctor profile','https://visionplus.net.in/doctors.php','2026-11-02','high','M.S. Ophthalmology','approved','The official doctor listing identifies the qualification but does not state institution or completion year.'),
('doctor',1,'MBBS and institution','Clinic profile / original credential required','https://visionplus.net.in/doctors.php','2026-11-02','low',NULL,'internal','The official doctor listing reviewed on 2026-11-02 does not state MBBS. Confirm degree, institution, and year with the clinic before publication.'),
('doctor',1,'M.S. institution and completion year','Clinic profile / original credential required','https://visionplus.net.in/doctors.php','2026-11-02','low',NULL,'internal','Public profile wording does not confirm Maulana Azad Medical College or 1995. Confirm from credential.'),
('doctor',1,'Iladevi fellowship title and dates','Clinic / original certificate required','https://www.ficci.in/','2026-11-02','low',NULL,'internal','Confirm exact title, dates, and institution name with a certificate before publication.'),
('doctor',1,'Medical registration and current status','Delhi Medical Council register required','https://www.delhimedicalcouncil.org/','2026-11-02','low',NULL,'internal','Confirm current registration details and correct council record before publication.'),
('doctor',1,'Historical experience chronology','Clinic-verified CV required','https://visionplus.net.in/doctors.php','2026-11-02','low',NULL,'internal','Confirm roles and dates for Max Healthcare, MMR Eye Institute, and ICARE before publication.'),
('doctor',1,'Current professional memberships','Membership records required','https://visionplus.net.in/doctors.php','2026-11-02','low',NULL,'internal','Confirm current membership status and distinguish historical memberships.'),
('doctor',1,'FICCI 2009 contribution attribution','Original FICCI report required','https://www.ficci.in/','2026-11-02','low',NULL,'internal','Confirm precise attribution in the original July 2009 report before publication.'),
('doctor',1,'Authorised doctor photographs','Clinic-approved original image required','https://visionplus.net.in/doctors.php','2026-11-02','medium',NULL,'internal','Do not copy or synthesize a doctor portrait. Upload an authorised image through the admin panel.');

-- ============ DIAGNOSTIC TESTS ============
INSERT INTO diagnostic_tests (title, description, status, sort_order) VALUES
('Refraction','Precise measurement of spectacle power for distance and near, using objective and subjective techniques.','published',1),
('Slit-Lamp Examination','Detailed magnified examination of the eyelids, cornea, lens and front of the eye.','published',2),
('Biometry','Ultrasound or optical measurement of eye length and corneal curvature to calculate IOL power before cataract surgery.','published',3),
('Corneal Topography / Tomography','Mapping of corneal shape and thickness — essential for detecting keratoconus and planning refractive surgery.','published',4),
('Pachymetry','Measurement of corneal thickness, a key safety parameter before laser vision correction.','published',5),
('Intraocular Pressure','Screening measurement for glaucoma, often combined with optic nerve evaluation.','published',6),
('Dilated Retinal Examination','Widening of the pupil to inspect the retina and optic nerve, recommended periodically and for diabetes, high myopia or symptoms.','published',7),
('OCT Scan','Cross-sectional imaging of the retina and optic nerve, used when clinically indicated for macular or nerve evaluation.','published',8);

-- The imported educational copy has not been clinically reviewed by Dr. Aurora.
-- Do not present her as the author or medical reviewer until the clinic approves it.
UPDATE treatments SET medical_reviewer = NULL;
UPDATE eye_conditions SET medical_reviewer = NULL;
UPDATE blog_posts SET author = 'Vision Plus Eye Centre Patient Education', medical_reviewer = NULL;
UPDATE treatments SET status = 'review' WHERE status = 'published';
UPDATE eye_conditions SET status = 'review' WHERE status = 'published';
UPDATE blog_posts SET status = 'review' WHERE status = 'published';
UPDATE diagnostic_tests SET status = 'review' WHERE status = 'published';
