export function generateWhatappLink(phoneNumber = '447450031259', message = '') {
    const cleanPhone = String(phoneNumber || '447450031259').replace(/[^\d]/g, '');
    const encodedMessage = encodeURIComponent(message);
    return encodedMessage
        ? `https://wa.me/${cleanPhone}?text=${encodedMessage}`
        : `https://wa.me/${cleanPhone}`;
}
