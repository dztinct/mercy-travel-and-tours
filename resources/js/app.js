import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import mobileNavigation from './mobile-navigation';
import enquiryForm from './enquiry-form';
import faqAccordion from './faq-accordion';

// Livewire owns Alpine and its plugins. This is the only public startup path.
Alpine.data('mobileNavigation', mobileNavigation);
Alpine.data('enquiryForm', enquiryForm);
Alpine.data('faqAccordion', faqAccordion);
Livewire.start();
