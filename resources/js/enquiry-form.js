const blankFields = () => ({
    name: '', service: '', package: '', destination: '', period: '', travellers: '', message: '',
    school: '', representative: '', students: '', school_period: '', school_requirements: '',
});

function text(value) {
    if (typeof value !== 'string') return '';
    const result = value.replace(/\r\n?/g, '\n').replace(/[\u0000-\u0008\u000b\u000c\u000e-\u001f\u007f]/g, '').trim();
    return result.toWellFormed ? result.toWellFormed() : result;
}

export default function enquiryForm(config) {
    return {
        fields: { ...blankFields(), service: config.initialService, package: config.initialPackage },
        schoolGroup: false,
        errors: {},
        prepared: '',
        subject: '',
        channel: '',
        status: '',
        copying: false,

        get selectedPackage() {
            return this.fields.service === 'holiday-packages'
                ? config.packages.find((item) => item.slug === this.fields.package) : null;
        },
        get educational() {
            return this.schoolGroup || this.selectedPackage?.educational === true;
        },
        changed(field) {
            this.prepared = ''; this.subject = ''; this.channel = ''; this.status = '';
            if (field) delete this.errors[field];
        },
        serviceChanged() {
            if (this.fields.service !== 'holiday-packages') this.fields.package = '';
            this.changed('service');
            delete this.errors.package;
            this.contextChanged();
        },
        contextChanged() {
            this.changed();
            const hidden = this.educational ? ['period', 'travellers']
                : ['school', 'representative', 'students', 'school_period', 'school_requirements'];
            for (const field of hidden) delete this.errors[field];
        },
        focusError(field) {
            this.$el.querySelector(`[data-field="${field}"]`)?.focus();
        },
        prepare() {
            this.prepared = ''; this.subject = ''; this.channel = ''; this.status = '';
            const errors = {};
            const values = Object.fromEntries(Object.keys(blankFields()).map((key) => [key, text(this.fields[key])]));
            const active = ['name', 'destination', 'message', ...(this.educational
                ? ['school', 'representative', 'school_period', 'school_requirements'] : ['period'])];
            for (const field of active) {
                if (values[field].length > config.limits[field]) {
                    errors[field] = config.validation.too_long.replace('{field}', config.labels[field]).replace('{max}', config.limits[field]);
                }
            }
            for (const field of ['name', ...(this.educational ? ['school', 'representative'] : [])]) {
                if (!values[field]) errors[field] = config.validation.required.replace('{field}', config.labels[field]);
            }
            const service = config.services.find((item) => item.id === values.service);
            if (!service) errors.service = config.validation.service;
            if (values.service === 'holiday-packages' && values.package && !this.selectedPackage) errors.package = config.validation.package;
            const countField = this.educational ? 'students' : 'travellers';
            if (values[countField] !== '' && (!/^[1-9][0-9]*$/.test(values[countField]) || Number(values[countField]) > config.maxPeople)) {
                errors[countField] = config.validation.number;
            }
            this.errors = errors;
            if (Object.keys(errors).length) {
                this.$nextTick(() => this.$refs.errors.focus());
                return false;
            }

            const messageValues = {
                ...values, company: text(config.company), service: service.label,
                package: this.selectedPackage?.title || '',
                period: this.educational ? values.school_period : values.period,
                travellers: this.educational ? '' : values.travellers,
                school: this.educational ? values.school : '',
                representative: this.educational ? values.representative : '',
                students: this.educational ? values.students : '',
                school_requirements: this.educational ? values.school_requirements : '',
            };
            // Drop whole optional lines, then substitute once so visitor text is never a template.
            this.prepared = config.messageTemplate.split('\n').filter((line) =>
                [...line.matchAll(/\{([a-z_]+)\}/g)].every(([, key]) => Boolean(messageValues[key]))
            ).map((line) => line.replace(/\{([a-z_]+)\}/g, (_, key) => messageValues[key] || '')).join('\n').trim();
            this.subject = config.subjectTemplate.replace('{service}', service.label);
            this.$nextTick(() => this.$refs.review.focus());
            return true;
        },
        selectChannel(channel) {
            if (!this.prepared || !['email', 'whatsapp'].includes(channel)) return;
            if ((channel === 'email' && !config.email) || (channel === 'whatsapp' && !config.whatsapp)) return;
            this.channel = channel;
            this.$nextTick(() => this.$refs.handoff.focus());
        },
        get handoffUrl() {
            if (!this.prepared) return null;
            try {
                if (this.channel === 'email' && typeof config.email === 'string' && /^[^\s@?&#:]+@[^\s@?&#:]+$/.test(config.email)) {
                    const recipient = encodeURIComponent(config.email).replace(/%40/g, '@');
                    return `mailto:${recipient}?subject=${encodeURIComponent(this.subject)}&body=${encodeURIComponent(this.prepared)}`;
                }
                if (this.channel === 'whatsapp' && /^https:\/\/wa\.me\/[1-9][0-9]{7,14}$/.test(config.whatsapp)) {
                    return `${config.whatsapp}?text=${encodeURIComponent(this.prepared)}`;
                }
            } catch {
                // The readable preview and manual-copy fallback remain available.
                return null;
            }
            return null;
        },
        async copyMessage() {
            if (!this.prepared || this.copying) return;
            const message = this.prepared;
            this.copying = true;
            try {
                await navigator.clipboard.writeText(message);
                if (this.prepared === message) this.status = config.copied;
            } catch {
                if (this.prepared === message) {
                    this.status = config.copyFailed;
                    this.$refs.preview.focus();
                    this.$refs.preview.select();
                }
            } finally {
                this.copying = false;
            }
        },
    };
}
