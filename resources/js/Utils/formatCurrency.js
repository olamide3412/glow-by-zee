export function formatCurrency(value, decimals = 2) {
    return new Intl.NumberFormat('en-GB', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(value);
}

export function formatGBP(amountInPence, includeDecimals = true) {
    if (amountInPence === undefined || amountInPence === null || isNaN(amountInPence)) {
        return '£0.00';
    }
    const pounds = Number(amountInPence) / 100;
    return '£' + new Intl.NumberFormat('en-GB', {
        minimumFractionDigits: includeDecimals ? 2 : 0,
        maximumFractionDigits: includeDecimals ? 2 : 0,
    }).format(pounds);
}
