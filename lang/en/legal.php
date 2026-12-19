<?php

return [
    'impressum' => 'Legal Notice (Impressum)',
    'privacy' => 'Privacy Policy',
    'pending' => 'Legal information is awaiting client and legal review. This temporary page is not a completed legal notice or privacy policy.',
    'template_description' => 'Draft structure for client and qualified legal review.',
    'review_heading' => 'Draft template — approval outstanding',
    'launch_blocker' => 'The missing information and approved final wording must be completed before public launch.',
    'contents' => 'On this page',
    'supply_heading' => 'To be supplied and approved',
    'contact_heading' => 'Business contact currently supplied',
    'contact_note' => 'These contact channels and the city do not replace the missing legal identity, serviceable address or data-controller details.',
    'impressum_sections' => [
        'identity' => [
            'heading' => 'Legal business identity and address',
            'description' => 'The trading name and city are known. The exact legal operator and full business address have not been confirmed.',
            'required' => ['Full legal name, legal form where applicable and serviceable business address.', 'Client-approved legal contact details; do not substitute an assumed office address.'],
        ],
        'representation' => [
            'heading' => 'Authorized representation',
            'description' => 'The founder biography does not establish who legally represents the business.',
            'required' => ['Authorized representative and capacity, if applicable to the confirmed legal form.', 'Adviser confirmation of any other applicable responsibility disclosures.'],
        ],
        'registration' => [
            'heading' => 'Registration details, if applicable',
            'description' => 'No registration number, register or registration court has been supplied.',
            'required' => ['Applicable register, registration number and responsible register authority/court.', 'Confirmation of which registration disclosures apply to the actual business.'],
        ],
        'tax' => [
            'heading' => 'Tax identification disclosures, if applicable',
            'description' => 'No tax identifier is inserted in this template.',
            'required' => ['Confirmed VAT or economic identification details where publication is applicable.', 'Adviser review of the required identifiers; do not publish unrelated private tax identifiers.'],
        ],
        'regulated_services' => [
            'heading' => 'Service-specific legal disclosures',
            'description' => 'The business must confirm its actual role in travel arrangements, insurance assistance and visa guidance.',
            'required' => ['Applicable regulatory authority, authorization and professional disclosures, only where confirmed and required.', 'Review of travel organizer/intermediary obligations and any applicable consumer-information or dispute-resolution notices.'],
        ],
    ],
    'privacy_sections' => [
        'controller' => [
            'heading' => 'Data controller identity',
            'description' => 'The exact legal person responsible for processing has not been confirmed. A trading name or founder biography is insufficient to fill this section.',
            'required' => ['Controller’s legal identity, serviceable address and privacy contact channel.', 'Representative and data protection officer details, where applicable.'],
        ],
        'hosting' => [
            'heading' => 'Hosting provider and recipients',
            'description' => 'The production hosting arrangement is still pending; a likely provider must not be presented as the contracted provider.',
            'required' => ['Contracted provider’s legal entity, hosting locations, processors and relevant subprocessors.', 'Processing arrangements, purposes, lawful bases and any international-transfer safeguards applicable to the actual deployment.'],
        ],
        'logs' => [
            'heading' => 'Server access and application logs',
            'description' => 'Confirm the actual logging configuration with the hosting provider before describing collected request data or retention.',
            'required' => ['Actual logged fields, such as IP address, request time, requested URL, status and browser information, where collected.', 'Purposes, lawful basis, authorized access, retention/deletion and treatment of error logs and backups.'],
        ],
        'cookies' => [
            'heading' => 'Session, security and authentication cookies',
            'description' => 'The application uses Laravel session and CSRF protection. Administrator authentication supports a selected “remember me” option, and the admin interface supports saved display preferences. Final cookie, device-storage and consent wording requires a review of the deployed technologies.',
            'required' => ['Actual cookie and admin preference-storage names, purposes, lifetimes, scopes and security flags, including any administrator authentication cookie.', 'Documented necessity/exemption or consent assessment for each technology. Do not assume that a banner is required or unnecessary.'],
        ],
        'direct_contact' => [
            'heading' => 'Direct telephone and email contact',
            'description' => 'Visitors may contact the business using their telephone or email application. The handling of incoming communications must be documented separately from the website form.',
            'required' => ['Data processed for calls/emails and subsequent discussions, purposes, lawful bases and recipients/providers.', 'Mailbox/call-record practices, access, retention, deletion and applicable international transfers.'],
        ],
        'enquiry' => [
            'heading' => 'Local enquiry preparation and clipboard',
            'description' => 'The enquiry form prepares text in your browser’s memory and does not submit or save its entries to this website. Copying writes to the device clipboard only when requested. Opening a contact link hands the prepared content to the chosen service; you must send the message yourself.',
            'required' => ['Review of these actual browser-only functions and the explanation of voluntary clipboard/external handoff.', 'Approved wording distinguishing local preparation from the business’s handling of communications received later.'],
        ],
        'whatsapp' => [
            'heading' => 'External WhatsApp links',
            'description' => 'WhatsApp is linked directly rather than embedded. Activating an external contact link can disclose request/device data and any prefilled message to the provider. The website does not confirm delivery.',
            'required' => ['Actual provider identity, processing roles, applicable terms/privacy information and purposes/lawful bases.', 'Relevant recipients, international transfers and the business’s conversation retention/deletion practices.'],
        ],
        'social' => [
            'heading' => 'External social media links',
            'description' => 'Instagram and TikTok profiles are linked directly. No social media embed is installed. Activating a profile link opens the external provider and can disclose request/device data to that provider.',
            'required' => ['Confirmed profiles and providers, privacy information, roles and applicable purposes/lawful bases.', 'Assessment of external processing and transfers before enabling profiles or any additional technology.'],
        ],
        'retention' => [
            'heading' => 'Retention and deletion practices',
            'description' => 'No blanket retention period is invented. Actual periods or criteria must match the business, hosting and communication practices.',
            'required' => ['Periods or criteria for logs, sessions/authentication, email and WhatsApp communications, and backups.', 'Applicable legal retention duties, deletion procedures and responsible persons.'],
        ],
        'rights' => [
            'heading' => 'Applicable data subject rights',
            'description' => 'The final notice must explain rights and their applicable conditions: access, rectification, erasure, restriction, portability, objection, withdrawal of consent where relied on, and complaints.',
            'required' => ['Adviser-approved explanation of rights applicable to the actual processing.', 'Contact channel and procedure for handling requests and any relevant processing-specific information.'],
        ],
        'authority' => [
            'heading' => 'Relevant supervisory authority',
            'description' => 'The correct authority and its current contact details must be confirmed using the actual controller and applicable jurisdiction. The city alone does not complete this section.',
            'required' => ['Confirmed supervisory authority and official contact information.', 'Approved explanation of the complaint route and any other applicable remedies.'],
        ],
    ],
];
