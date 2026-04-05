<?php

return [
    'contact' => [
        'email' => 'info.mediguiderwanda@gmail.com',
        'phone' => '+250 782 487 669',
        'city' => 'Kigali, Rwanda',
        'address' => 'KG 7 Ave, Kigali Innovation District',
    ],

    'navigation' => [
        ['label' => 'Home',       'route' => 'home'],
        ['label' => 'About',      'route' => 'about'],
        ['label' => 'Services',   'route' => 'services.index'],
        ['label' => 'Pricing',    'route' => 'payment.index'],
        ['label' => 'Facilities', 'route' => 'facilities.index'],
        ['label' => 'Contact',    'route' => 'contact.create'],
    ],

    'mission' => 'To improve access to healthcare by providing trusted health advice and helping individuals navigate healthcare services effectively.',

    'vision' => 'To become a trusted health navigation platform supporting patients in accessing appropriate healthcare services across Rwanda.',

    'tagline' => 'Free healthcare navigation for every Rwandan.',

    'stats' => [
        ['value' => '5,200+', 'title' => 'patients guided', 'description' => 'Individuals successfully connected to the right care facility or service pathway this year.'],
        ['value' => '18+', 'title' => 'partner facilities', 'description' => 'Hospitals, clinics, and specialist centres in our trusted referral network across Rwanda.'],
        ['value' => '12', 'title' => 'free programs', 'description' => 'Care pathways covering maternity, pediatrics, chronic care, mental health, and more.'],
        ['value' => '100%', 'title' => 'free service', 'description' => 'All patient navigation guidance is provided at no cost, supported by our donors and partners.'],
    ],

    'impact' => [
        ['number' => '5,200+', 'label' => 'Patients guided', 'sublabel' => 'This year alone'],
        ['number' => '18+',    'label' => 'Partner facilities', 'sublabel' => 'Across Rwanda'],
        ['number' => '12',     'label' => 'Free programs', 'sublabel' => 'Care pathways'],
        ['number' => '100%',   'label' => 'Free to all', 'sublabel' => 'Always'],
    ],

    'services' => [
        [
            'slug' => 'maternity-navigation',
            'title' => 'Maternity navigation',
            'description' => 'Trimester planning, maternity package comparison, and escalation guidance for labour readiness.',
            'availability' => 'Available in Kigali, Musanze, Huye',
            'highlights' => ['ANC reminders', 'delivery readiness', 'specialist referral'],
        ],
        [
            'slug' => 'diagnostic-imaging',
            'title' => 'Diagnostic imaging',
            'description' => 'Help patients find facilities for ultrasound, X-ray, CT, MRI, and lab support with clear preparation steps.',
            'availability' => 'Referral and direct booking support',
            'highlights' => ['preparation notes', 'wait-time guidance', 'result follow-up'],
        ],
        [
            'slug' => 'chronic-care',
            'title' => 'Chronic care continuity',
            'description' => 'Follow-up management for diabetes, hypertension, asthma, renal disease, and long-term medication access.',
            'availability' => 'Monthly care plan support',
            'highlights' => ['medication continuity', 'review cadence', 'insurance alignment'],
        ],
        [
            'slug' => 'pediatric-care',
            'title' => 'Pediatric care access',
            'description' => 'Parents can quickly compare child-friendly facilities, vaccination support, and specialist pediatric referrals.',
            'availability' => 'General and specialist pediatrics',
            'highlights' => ['vaccination pathway', 'fever triage', 'child specialist routing'],
        ],
        [
            'slug' => 'mental-health',
            'title' => 'Mental health support',
            'description' => 'Structured discovery for counseling, psychiatric review, crisis escalation, and continuity planning.',
            'availability' => 'Private and hospital-linked services',
            'highlights' => ['crisis signals', 'follow-up planning', 'family support'],
        ],
        [
            'slug' => 'specialist-referral',
            'title' => 'Specialist referral desk',
            'description' => 'Translate vague requests into the right specialty and the right facility with documents ready before the visit.',
            'availability' => 'Cross-specialty guidance',
            'highlights' => ['document checklist', 'specialty matching', 'care handoff'],
        ],
    ],

    'journey' => [
        ['number' => '1', 'title' => 'Share your need',        'description' => 'Patients start with their symptoms, a referral, or a care goal — and are immediately guided toward the right care pathway.'],
        ['number' => '2', 'title' => 'Compare real options',   'description' => 'We surface verified facilities, estimated wait times, insurance coverage, and clear next steps — so you are never left guessing.'],
        ['number' => '3', 'title' => 'Take confident action',  'description' => 'Every pathway ends in a practical, clear next move: a visit, an appointment, document preparation, or a specialist referral.'],
    ],

    'service_packages' => [
        [
            'slug'        => 'medical-advice',
            'icon'        => '🩺',
            'label'       => 'Rwanda',
            'badge'       => 'Most popular',
            'title'       => 'Medical Advice',
            'cta'         => 'Request Medical Advice',
            'price_rwf'   => 2000,
            'price_label' => '2,000 RWF',
            'currency'    => 'RWF',
            'region'      => 'local',
            'description' => 'Get personalised medical guidance from a MediGuide expert. Choose how you want to connect after payment.',
            'features'    => [
                'Call a MediGuide expert',
                'Send inquiry via email',
                'Book a consultation time',
            ],
            'payment_methods' => ['momo', 'bank_rwf'],
        ],
        [
            'slug'        => 'appointment-booking',
            'icon'        => '📅',
            'label'       => 'Rwanda',
            'badge'       => null,
            'title'       => 'Appointment, Insurance & Follow-up',
            'cta'         => 'Book Appointment Assistance',
            'price_rwf'   => 5000,
            'price_label' => '5,000 RWF',
            'currency'    => 'RWF',
            'region'      => 'local',
            'description' => 'Full appointment facilitation with insurance check and 2-week follow-up support.',
            'features'    => [
                'Request appointment booking',
                'Send inquiry',
                'Talk with MediGuide expert',
                'Insurance compatibility check',
                'Appointment facilitation',
                '2-week follow-up',
            ],
            'payment_methods' => ['momo', 'bank_rwf'],
        ],
        [
            'slug'        => 'international-patient',
            'icon'        => '🌍',
            'label'       => 'International',
            'badge'       => 'Global',
            'title'       => 'International Healthcare Coordination',
            'cta'         => 'Request Healthcare Coordination',
            'price_rwf'   => null,
            'price_label' => '20 USD / 20 EUR',
            'currency'    => 'USD/EUR',
            'region'      => 'international',
            'description' => 'Full coordination service for patients outside Rwanda seeking specialist care.',
            'features'    => [
                'Specialist identification',
                'Appointment coordination',
                'Insurance compatibility check',
                'Cost estimation',
                'Case follow-up support',
            ],
            'payment_methods' => ['bank_usd', 'bank_eur', 'international_gateway'],
        ],
    ],

    'payment_info' => [
        'momo' => [
            'label'       => 'Mobile Money',
            'icon'        => '📱',
            'description' => 'MTN Mobile Money or Airtel Money',
            'number'      => '+250 782 487 669',
            'name'        => 'MediGuide Rwanda',
            'instructions'=> 'Send payment to the number above, then enter your transaction ID below.',
        ],
        'bank_rwf' => [
            'label'       => 'Bank Transfer (RWF)',
            'icon'        => '🏦',
            'description' => 'Transfer in Rwandan Francs',
            'bank'        => 'Bank of Kigali',
            'account'     => '100-200-300-400',
            'account_name'=> 'MediGuide Rwanda Ltd',
            'instructions'=> 'Transfer to the account above and enter your reference number below.',
        ],
        'bank_usd' => [
            'label'       => 'Bank Transfer (USD)',
            'icon'        => '💵',
            'description' => 'International wire transfer in US Dollars',
            'bank'        => 'Bank of Kigali',
            'swift'       => 'BKIGRWRW',
            'account'     => 'USD-100-200-300',
            'account_name'=> 'MediGuide Rwanda Ltd',
            'instructions'=> 'Wire USD 20 to the account above and enter your transaction reference below.',
        ],
        'bank_eur' => [
            'label'       => 'Bank Transfer (EUR)',
            'icon'        => '💶',
            'description' => 'International wire transfer in Euros',
            'bank'        => 'Bank of Kigali',
            'swift'       => 'BKIGRWRW',
            'account'     => 'EUR-100-200-300',
            'account_name'=> 'MediGuide Rwanda Ltd',
            'instructions'=> 'Wire EUR 20 to the account above and enter your transaction reference below.',
        ],
        'international_gateway' => [
            'label'       => 'International Card / Gateway',
            'icon'        => '💳',
            'description' => 'Visa, Mastercard or PayPal',
            'instructions'=> 'You will be redirected to our secure payment partner. Enter your card details and return here to confirm.',
        ],
    ],

    'metrics' => [
        ['icon' => '♡', 'title' => 'Patient-centred care', 'description' => 'Every service is designed around what a patient actually needs to take confident, informed healthcare action.'],
        ['icon' => '◎', 'title' => 'No cost to patients', 'description' => 'MediGuide navigation is entirely free. No registration, no fees, no barriers — ever.'],
        ['icon' => '✦', 'title' => 'Community health model', 'description' => 'We work alongside community health workers and local facilities to ensure trusted, accurate guidance.'],
    ],

    'support' => [
        ['icon' => '🤝', 'title' => 'Donate to our mission', 'description' => 'Your contribution directly funds free navigation services for patients who need guidance most across Rwanda.'],
        ['icon' => '📋', 'title' => 'Volunteer with us', 'description' => 'Join our growing network of community health navigators and healthcare professionals making a difference.'],
        ['icon' => '🏥', 'title' => 'Partner with us', 'description' => 'Healthcare facilities and organisations can join our referral network to improve patient access.'],
    ],

    'about_story' => [
        ['title' => 'Closing the healthcare information gap', 'description' => 'MediGuide was founded to reduce the confusion patients experience when translating symptoms and referrals into real, actionable care decisions across Rwanda.'],
        ['title' => 'Built around Rwandan healthcare realities', 'description' => 'Our services are structured around local care pathways — referral chains, maternal planning, chronic care continuity, and facility accessibility by district.'],
        ['title' => 'Free, for everyone, always', 'description' => 'We believe that access to clear healthcare guidance is a right, not a privilege. All our navigation services are provided at no cost to patients.'],
    ],

    'about_principles' => [
        ['icon' => '01', 'title' => 'Clarity above all', 'description' => 'Every interaction should help a patient understand their next step — not just present information.'],
        ['icon' => '02', 'title' => 'Calm, trusted design', 'description' => 'We use warmth, clear hierarchy, and open space to lower anxiety around complex healthcare decisions.'],
        ['icon' => '03', 'title' => 'Outcomes over outputs', 'description' => 'We measure success by whether patients reached the right care — not by website visits or page views.'],
    ],

    'values' => [
        ['icon' => '♡', 'title' => 'Compassion',    'description' => 'Every patient interaction is grounded in empathy and genuine respect for their healthcare journey.'],
        ['icon' => '◎', 'title' => 'Equity',        'description' => 'All services are free and accessible to every Rwandan, regardless of economic background or location.'],
        ['icon' => '✦', 'title' => 'Clarity',       'description' => 'We translate the complexity of healthcare systems into simple, actionable next steps patients can trust.'],
        ['icon' => '⟲', 'title' => 'Continuity',    'description' => 'We support patients through their whole journey — not just at the moment of first contact.'],
        ['icon' => '⊕', 'title' => 'Partnership',   'description' => 'We collaborate with facilities, insurers, and community health workers as one integrated system.'],
        ['icon' => '◈', 'title' => 'Accountability', 'description' => 'We measure our impact and report transparently to donors, partners, and the communities we serve.'],
    ],

    'team' => [
        ['initials' => 'DK', 'name' => 'Dr. David Kagabo',  'role' => 'Executive Director',          'description' => 'Public health physician with 15 years of experience in Rwanda\'s healthcare system and policy.'],
        ['initials' => 'CM', 'name' => 'Chantal Mukamana', 'role' => 'Head of Patient Navigation',  'description' => 'Social worker and patient advocate committed to bridging the gap between patients and care.'],
        ['initials' => 'EM', 'name' => 'Eric Mugisha',     'role' => 'Technology Lead',             'description' => 'Builds digital tools that bring healthcare information directly into communities across Rwanda.'],
    ],

    'testimonials' => [
        [
            'initials' => 'AM',
            'name'     => 'Amina M.',
            'location' => 'Kigali',
            'quote'    => 'MediGuide helped me understand my options for maternal care before my delivery. I felt supported and informed at every single step.',
        ],
        [
            'initials' => 'JK',
            'name'     => 'Jean-Pierre K.',
            'location' => 'Musanze',
            'quote'    => 'Finding the right specialist for my father\'s condition was overwhelming until MediGuide\'s team walked us through our options with patience and clarity.',
        ],
        [
            'initials' => 'GU',
            'name'     => 'Grace U.',
            'location' => 'Huye',
            'quote'    => 'The referral guidance saved us both time and money. We knew exactly which facility to visit and what documents to prepare in advance.',
        ],
    ],

    'partners' => [
        ['name' => 'Rwanda Biomedical Centre', 'short' => 'RBC'],
        ['name' => 'Ministry of Health',       'short' => 'MoH'],
        ['name' => 'Partners in Health',       'short' => 'PIH'],
        ['name' => 'UNICEF Rwanda',            'short' => 'UNICEF'],
        ['name' => 'WHO Rwanda',               'short' => 'WHO'],
        ['name' => 'RSSB',                     'short' => 'RSSB'],
    ],

    'contact_highlights' => [
        ['icon' => '01', 'title' => 'Free guidance',       'description' => 'All navigation support is completely free. No registration, no fees, no conditions.'],
        ['icon' => '02', 'title' => 'Referral assistance', 'description' => 'Already have a referral but unsure what to do next? We help you take the right step with clarity.'],
        ['icon' => '03', 'title' => 'Care navigation',     'description' => 'Tell us your health need and we connect you to the right facility, specialist, or care pathway.'],
    ],

    'inquiry_types' => [
        ['value' => 'appointment-request', 'label' => 'Appointment request'],
        ['value' => 'facility-guidance', 'label' => 'Facility guidance'],
        ['value' => 'service-navigation', 'label' => 'Service navigation'],
        ['value' => 'referral-support', 'label' => 'Referral support'],
        ['value' => 'general-question', 'label' => 'General question'],
    ],

    'facilities' => [
        [
            'id' => 'chuk',
            'name' => 'CHUK',
            'image' => '/images/facilities/chuk.jpg',
            'city' => 'Kigali',
            'type' => 'Referral hospital',
            'wait_time' => 'Same day triage for urgent referrals',
            'insurance' => 'RAMA, RSSB, private insurers',
            'description' => 'Central referral option for emergency medicine, internal medicine, surgery, pediatrics, and complex imaging.',
            'specialties' => ['Emergency care', 'Internal medicine', 'Surgery', 'Advanced imaging'],
        ],
        [
            'id' => 'kfh',
            'name' => 'King Faisal Hospital Rwanda',
            'image' => '/images/facilities/kfh.jpg',
            'city' => 'Kigali',
            'type' => 'Specialist hospital',
            'wait_time' => 'Fast-track specialty booking available',
            'insurance' => 'Private insurers, employer cover, self-pay',
            'description' => 'High-complexity specialty access for cardiology, oncology, maternity, diagnostics, and surgical consultation.',
            'specialties' => ['Cardiology', 'Oncology', 'Maternity', 'Diagnostics'],
        ],
        [
            'id' => 'rmh',
            'name' => 'Rwanda Military Hospital',
            'image' => '/images/facilities/rmh.jpg',
            'city' => 'Kigali',
            'type' => 'General and specialist hospital',
            'wait_time' => 'Appointment slots updated weekly',
            'insurance' => 'RAMA, military cover, private insurers',
            'description' => 'General and specialty services with strong continuity for imaging, chronic care reviews, and outpatient consultations.',
            'specialties' => ['Outpatient clinics', 'Imaging', 'Family medicine', 'Specialist review'],
        ],
        [
            'id' => 'bccoe',
            'name' => 'Butaro Cancer Centre of Excellence',
            'image' => '/images/facilities/bccoe.jpg',
            'city' => 'Burera',
            'type' => 'Oncology centre',
            'wait_time' => 'Referral-led oncology intake',
            'insurance' => 'Referral and program-dependent coverage',
            'description' => 'A key cancer care destination for oncology referrals, diagnostic coordination, and long-term treatment follow-up.',
            'specialties' => ['Oncology', 'Cancer follow-up', 'Referral coordination'],
        ],
        [
            'id' => 'kabgayi',
            'name' => 'Kabgayi Hospital',
            'image' => '/images/facilities/kabgayi.jpg',
            'city' => 'Muhanga',
            'type' => 'District hospital',
            'wait_time' => 'General visits within standard clinic flow',
            'insurance' => 'Community-based insurance, RAMA',
            'description' => 'Useful for maternal care, general medicine, pediatrics, and locally accessible follow-up treatment.',
            'specialties' => ['Maternal health', 'General medicine', 'Pediatrics'],
        ],
        [
            'id' => 'butare',
            'name' => 'CHUB',
            'image' => '/images/facilities/butare.jpg',
            'city' => 'Huye',
            'type' => 'University teaching hospital',
            'wait_time' => 'Referral and specialist review pathway',
            'insurance' => 'RAMA, RSSB, selected private cover',
            'description' => 'Major southern referral option with teaching-hospital depth across surgery, pediatrics, and internal medicine.',
            'specialties' => ['Teaching referral', 'Surgery', 'Pediatrics', 'Internal medicine'],
        ],
    ],
];

