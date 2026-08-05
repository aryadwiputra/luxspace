import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('shippingForm', () => ({
    name: '',
    email: '',
    address: '',
    phone: '',
    courier: '',
    payment: '',
    get isValid() {
        return this.name && this.email && this.address && this.phone && this.courier && this.payment;
    },
}));

Alpine.start();
