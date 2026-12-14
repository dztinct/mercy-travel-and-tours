export default function faqAccordion() {
    return {
        expanded: false,
        init() {
            this.sync();
        },
        sync() {
            // Read the native disclosure state, including keyboard and programmatic changes.
            this.expanded = this.$el.open === true;
        },
    };
}
