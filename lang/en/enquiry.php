<?php

return [
    'heading' => 'Plan your next adventure.',
    'intro' => 'Share a few details about your travel plans and prepare an enquiry to send directly to :company. This website does not accept online bookings or payments.',
    'form_heading' => 'Prepare your travel enquiry',
    'required_help' => 'Fields marked * are required. Leave unknown travel details blank. Counts must be whole numbers from 1 to 10,000.',
    'travel_details' => 'Travel details',
    'school_toggle' => 'This enquiry is for a school group.',
    'school_heading' => 'School-group details',
    'school_help' => 'Provide the school’s adult contact and general group needs only. Do not enter individual student names, birthdates, passport details, medical information or identity documents.',
    'no_packages' => 'You can enquire without selecting a package. Tell us about the travel experience you have in mind.',
    'review_heading' => 'Review your enquiry',
    'preview_label' => 'Prepared enquiry message',
    'handoff_heading' => 'Before opening your contact service',
    'handoff' => [
        'email' => 'Your email app will open with the prepared enquiry. Review it and send it yourself. This website has not sent a message.',
        'whatsapp' => 'WhatsApp will open with the prepared enquiry. Review it and send it yourself. This website has not sent a message.',
    ],
    'handoff_help' => 'If your contact app does not open or the enquiry is too long for an app link, copy the message and use the direct contact options below.',
    'open_email' => 'Open email app',
    'open_whatsapp' => 'Open WhatsApp',
    'link_failed' => 'Unable to prepare this contact link. Copy the message and contact us directly.',
    'direct_heading' => 'Prefer to contact us directly?',
    'direct_help' => 'You can call or email us directly without completing this form.',
    'no_javascript' => 'Message preparation requires JavaScript. Please use the direct contact links below.',
    'fields' => [
        'name' => 'Full Name',
        'service' => 'Requested Service',
        'package' => 'Holiday Package',
        'destination' => 'Preferred Destination',
        'period' => 'Preferred Travel Date or Period',
        'travellers' => 'Number of Travellers',
        'message' => 'Additional Requirements',
        'school' => 'School Name',
        'representative' => 'Representative Name',
        'students' => 'Approximate Number of Students',
        'school_period' => 'Preferred Travel Period',
        'school_requirements' => 'General School-Group Requirements',
    ],
    'options' => [
        'select_service' => 'Select a service',
        'general' => 'General Enquiry',
        'flexible' => 'Flexible / To be agreed',
        'select_package' => 'Select a package (optional)',
    ],
    'placeholders' => [
        'name' => 'Enter your name',
        'destination' => 'Where would you like to go?',
        'message' => 'Tell us about your travel plans…',
        'school' => 'Enter school name',
    ],
    'actions' => [
        'prepare' => 'Prepare Enquiry',
        'email' => 'Prepare Email Enquiry',
        'whatsapp' => 'Send via WhatsApp',
        'copy' => 'Copy Enquiry Message',
        'call' => 'Call Us',
    ],
    'validation' => [
        'heading' => 'Please check the following fields.',
        'required' => '{field} is required.',
        'too_long' => '{field} must not exceed {max} characters.',
        'name' => 'Please enter your name',
        'service' => 'Please select a service',
        'number' => 'Please enter a whole number from 1 to 10,000.',
        'message' => 'Please shorten your message',
        'package' => 'Please choose a valid package',
    ],
    'privacy_notice' => 'Your entries are prepared in your browser and are not saved by this enquiry form. When you choose email or WhatsApp, the selected service opens with your prepared message. Review and send it yourself. Do not include passport details, medical information or children\'s personal details. See our Privacy Policy for more information.',
    'confirmation_notice' => 'An enquiry does not confirm availability or a booking. Arrangements and payment terms are agreed directly with :company.',
    'copied' => 'Enquiry copied to clipboard.',
    'copy_failed' => 'Unable to copy automatically. Please select and copy the message.',
    'message_template' => 'Hello {company},

I would like to enquire about the following service:
Service: {service}
Package: {package}
Name: {name}
Destination: {destination}
Preferred travel period: {period}
Number of travellers: {travellers}
School: {school}
Representative: {representative}
Approximate number of students: {students}
General school-group requirements: {school_requirements}
Additional requirements: {message}

Please provide more information and a quotation. Thank you.',
    'email_subject' => 'Travel enquiry — {service}',
];
