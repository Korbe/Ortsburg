const priceFormatter = new Intl.NumberFormat('de-AT', { style: 'currency', currency: 'EUR' });

export const formatPrice = (value) => priceFormatter.format(value);

export const DAY_NAMES = ['', 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag', 'Sonntag'];

export const formatHour = (hhmm) => {
    const [h, m] = hhmm.split(':');
    return m === '00' ? `${Number(h)}` : `${Number(h)}:${m}`;
};
