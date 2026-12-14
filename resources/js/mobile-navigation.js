export default function mobileNavigation() {
    return {
        menuOpen: false,
        previousOverflow: '',
        desktop: null,
        breakpointListener: null,

        init() {
            this.desktop = window.matchMedia('(min-width: 80rem)');
            this.breakpointListener = () => {
                if (this.desktop.matches) this.closeMenu();
            };
            this.desktop.addEventListener('change', this.breakpointListener);
        },

        openMenu() {
            if (this.menuOpen || this.desktop.matches) return;
            this.previousOverflow = document.documentElement.style.overflow;
            this.$refs.dialog.showModal();
            this.menuOpen = true;
            document.documentElement.style.overflow = 'hidden';
            this.$nextTick(() => this.$refs.closeButton.focus());
        },

        closeMenu() {
            if (!this.menuOpen) return;
            this.$refs.dialog.close();
            this.onClosed();
        },

        onClosed() {
            if (!this.menuOpen) return;
            this.menuOpen = false;
            document.documentElement.style.overflow = this.previousOverflow;
            const target = this.desktop.matches ? this.$refs.brand : this.$refs.menuButton;
            if (target?.isConnected) target.focus();
        },

        onBackdrop(event) {
            if (event.target !== this.$refs.dialog) return;
            const { left, right, top, bottom } = this.$refs.dialog.getBoundingClientRect();
            if (event.clientX < left || event.clientX > right || event.clientY < top || event.clientY > bottom) this.closeMenu();
        },

        destroy() {
            this.closeMenu();
            this.desktop?.removeEventListener('change', this.breakpointListener);
        },
    };
}
