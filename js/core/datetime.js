/* global _transListDateTimeFormat, timeAgo */

/**
 * Parse a UTC datetime string from the DB and return a display-ready object.
 *
 * Uses the organisation's ListDateTimeFormat setting (_transListDateTimeFormat)
 * and the same getUTC* extraction used across customers/vendors/products pages.
 *
 * @param {string|null} dateTimeStr  UTC datetime from DB e.g. "2026-12-23 14:30:00"
 * @returns {{ formatted: string, ago: string|null }}
 */
function r2kFormatDateTime(dateTimeStr) {
    if (!dateTimeStr) return { formatted: '—', ago: null };

    var parsed = new Date(dateTimeStr.replace(' ', 'T') + 'Z');
    if (isNaN(parsed.getTime())) return { formatted: dateTimeStr, ago: null };

    var dy  = parsed.getUTCDate();
    var mo  = parsed.getUTCMonth();
    var yr  = parsed.getUTCFullYear();
    var hr  = parsed.getUTCHours();
    var min = parsed.getUTCMinutes();
    var sec = parsed.getUTCSeconds();

    var months     = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    var monthsFull = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    var ampm       = hr >= 12 ? 'PM' : 'AM';
    var h12        = hr % 12 || 12;

    var fmt = (typeof _transListDateTimeFormat !== 'undefined' && _transListDateTimeFormat)
              ? _transListDateTimeFormat : 'd M Y h:i A';

    var tokens = {
        'd': String(dy).padStart(2, '0'),
        'j': String(dy),
        'm': String(mo + 1).padStart(2, '0'),
        'n': String(mo + 1),
        'Y': String(yr),
        'y': String(yr).slice(-2),
        'F': monthsFull[mo],
        'M': months[mo],
        'H': String(hr).padStart(2, '0'),
        'G': String(hr),
        'h': String(h12).padStart(2, '0'),
        'g': String(h12),
        'i': String(min).padStart(2, '0'),
        's': String(sec).padStart(2, '0'),
        'A': ampm,
        'a': ampm.toLowerCase(),
    };

    var formatted = fmt.replace(/[djmnYyFMHGhgisAa]/g, function (tok) {
        return tokens[tok] !== undefined ? tokens[tok] : tok;
    });

    var ago = (typeof timeAgo === 'function') ? timeAgo(dateTimeStr) : null;
    return { formatted: formatted, ago: ago };
}
