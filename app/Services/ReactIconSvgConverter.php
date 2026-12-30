<?php

namespace App\Services;

/**
 * Converts HTML icon font & JS icon placeholders (FontAwesome, Bootstrap Icons, Boxicons,
 * RemixIcon, Lucide, Feather, Phosphor, Material Icons, Iconify, Tabler) into self-contained
 * React Icons style inline SVG elements so uploaded themes never break or depend on icon fonts.
 */
class ReactIconSvgConverter
{
    /**
     * Exact icon-name to React Icons / Lucide / FA6-matched 24x24 SVG path definitions.
     * Mode 'fill' renders solid fill="currentColor"; 'stroke' renders stroke="currentColor".
     *
     * @var array<string, array{mode:string, viewBox?:string, body:string}>
     */
    private const ICONS = [
        // Arrows & Navigation
        'arrow-right' => ['mode' => 'stroke', 'body' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>'],
        'arrow-left' => ['mode' => 'stroke', 'body' => '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>'],
        'arrow-up' => ['mode' => 'stroke', 'body' => '<path d="M12 19V5"/><path d="m5 12 7-7 7 7"/>'],
        'arrow-down' => ['mode' => 'stroke', 'body' => '<path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>'],
        'arrow-up-right' => ['mode' => 'stroke', 'body' => '<path d="M7 17 17 7"/><path d="M7 7h10v10"/>'],
        'external-link' => ['mode' => 'stroke', 'body' => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>'],
        'chevron-right' => ['mode' => 'stroke', 'body' => '<path d="m9 18 6-6-6-6"/>'],
        'chevron-left' => ['mode' => 'stroke', 'body' => '<path d="m15 18-6-6 6-6"/>'],
        'chevron-up' => ['mode' => 'stroke', 'body' => '<path d="m18 15-6-6-6 6"/>'],
        'chevron-down' => ['mode' => 'stroke', 'body' => '<path d="m6 9 6 6 6-6"/>'],
        'bars' => ['mode' => 'stroke', 'body' => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>'],
        'menu' => ['mode' => 'stroke', 'body' => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>'],
        'xmark' => ['mode' => 'stroke', 'body' => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>'],
        'plus' => ['mode' => 'stroke', 'body' => '<path d="M5 12h14"/><path d="M12 5v14"/>'],
        'minus' => ['mode' => 'stroke', 'body' => '<path d="M5 12h14"/>'],
        'home' => ['mode' => 'stroke', 'body' => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>'],

        // Status, Checks & UI
        'check' => ['mode' => 'stroke', 'body' => '<path d="M20 6 9 17l-5-5"/>'],
        'circle-check' => ['mode' => 'fill', 'body' => '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1.41 14.59L6 12l1.41-1.41 3.18 3.17 6.59-6.59L18.59 8.59 10.59 16.59z"/>'],
        'check-double' => ['mode' => 'stroke', 'body' => '<path d="M18 6 7 17l-5-5"/><path d="m22 10-7.5 7.5L13 16"/>'],
        'circle-info' => ['mode' => 'stroke', 'body' => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>'],
        'triangle-exclamation' => ['mode' => 'stroke', 'body' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/>'],
        'circle-question' => ['mode' => 'stroke', 'body' => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>'],
        'search' => ['mode' => 'stroke', 'body' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>'],
        'eye' => ['mode' => 'stroke', 'body' => '<path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/>'],
        'share' => ['mode' => 'stroke', 'body' => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/>'],
        'download' => ['mode' => 'stroke', 'body' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>'],
        'upload' => ['mode' => 'stroke', 'body' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>'],
        'copy' => ['mode' => 'stroke', 'body' => '<rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>'],
        'link' => ['mode' => 'stroke', 'body' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>'],
        'bookmark' => ['mode' => 'stroke', 'body' => '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>'],
        'bell' => ['mode' => 'stroke', 'body' => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>'],
        'gear' => ['mode' => 'stroke', 'body' => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>'],
        'shield' => ['mode' => 'stroke', 'body' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>'],
        'lock' => ['mode' => 'stroke', 'body' => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>'],

        // Tech, Dev & Creative
        'code' => ['mode' => 'stroke', 'body' => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>'],
        'laptop-code' => ['mode' => 'stroke', 'body' => '<path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/><path d="m10 9-2 2 2 2"/><path d="m14 9 2 2-2 2"/>'],
        'desktop' => ['mode' => 'stroke', 'body' => '<rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/>'],
        'mobile' => ['mode' => 'stroke', 'body' => '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>'],
        'terminal' => ['mode' => 'stroke', 'body' => '<polyline points="4 17 10 11 4 5"/><line x1="12" x2="20" y1="19" y2="19"/>'],
        'database' => ['mode' => 'stroke', 'body' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19A9 3 0 0 0 21 19V5"/><path d="M3 12A9 3 0 0 0 21 12"/>'],
        'server' => ['mode' => 'stroke', 'body' => '<rect width="20" height="8" x="2" y="2" rx="2" ry="2"/><rect width="20" height="8" x="2" y="14" rx="2" ry="2"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/>'],
        'cloud' => ['mode' => 'stroke', 'body' => '<path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>'],
        'microchip' => ['mode' => 'stroke', 'body' => '<rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/>'],
        'wifi' => ['mode' => 'stroke', 'body' => '<path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/>'],
        'globe' => ['mode' => 'stroke', 'body' => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>'],
        'wrench' => ['mode' => 'stroke', 'body' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>'],
        'rocket' => ['mode' => 'stroke', 'body' => '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>'],
        'bolt' => ['mode' => 'fill', 'body' => '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>'],
        'sparkles' => ['mode' => 'stroke', 'body' => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/>'],
        'layer-group' => ['mode' => 'stroke', 'body' => '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>'],
        'palette' => ['mode' => 'stroke', 'body' => '<circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/>'],
        'pen-nib' => ['mode' => 'stroke', 'body' => '<path d="M15.707 21.293a1 1 0 0 1-1.414 0l-1.586-1.586a1 1 0 0 1 0-1.414l5.586-5.586a1 1 0 0 1 1.414 0l1.586 1.586a1 1 0 0 1 0 1.414z"/><path d="m18 13-1.375-6.874a1 1 0 0 0-.746-.776L3.235 2.028a1 1 0 0 0-1.207 1.207L5.35 15.879a1 1 0 0 0 .776.746L13 18"/><path d="m2.3 2.3 7.286 7.286"/><circle cx="11" cy="11" r="2"/>'],
        'pencil' => ['mode' => 'stroke', 'body' => '<path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/><path d="m15 5 4 4"/>'],
        'compass' => ['mode' => 'stroke', 'body' => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>'],
        'cube' => ['mode' => 'stroke', 'body' => '<path d="m21 8-9-5-9 5v8l9 5 9-5z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v9"/>'],
        'chart-line' => ['mode' => 'stroke', 'body' => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="m19 9-5 5-4-4-3 3"/>'],
        'chart-bar' => ['mode' => 'stroke', 'body' => '<line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/>'],

        // Portfolio, Education & Business
        'award' => ['mode' => 'stroke', 'body' => '<path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/>'],
        'trophy' => ['mode' => 'stroke', 'body' => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>'],
        'graduation-cap' => ['mode' => 'stroke', 'body' => '<path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>'],
        'book' => ['mode' => 'stroke', 'body' => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20"/>'],
        'briefcase' => ['mode' => 'stroke', 'body' => '<path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/>'],
        'building' => ['mode' => 'stroke', 'body' => '<rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>'],
        'user' => ['mode' => 'stroke', 'body' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
        'users' => ['mode' => 'stroke', 'body' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        'lightbulb' => ['mode' => 'stroke', 'body' => '<path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/>'],
        'bullseye' => ['mode' => 'stroke', 'body' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>'],
        'star' => ['mode' => 'fill', 'body' => '<path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>'],
        'heart' => ['mode' => 'fill', 'body' => '<path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>'],
        'fire' => ['mode' => 'fill', 'body' => '<path d="M13.5.67s.74 2.65.74 4.8c0 2.06-1.35 3.73-3.41 3.73-2.07 0-3.63-1.67-3.63-3.73l.03-.36C5.21 7.51 4 10.62 4 14c0 4.42 3.58 8 8 8s8-3.58 8-8C20 8.61 17.41 3.8 13.5.67zM11.71 19c-1.78 0-3.22-1.4-3.22-3.14 0-1.62 1.05-2.76 2.81-3.12 1.77-.36 3.6-1.21 4.62-2.58.39 1.29.59 2.65.59 4.04 0 2.65-2.15 4.8-4.8 4.8z"/>'],
        'clock' => ['mode' => 'stroke', 'body' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
        'calendar' => ['mode' => 'stroke', 'body' => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>'],
        'tag' => ['mode' => 'stroke', 'body' => '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>'],
        'folder' => ['mode' => 'stroke', 'body' => '<path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/>'],
        'file' => ['mode' => 'stroke', 'body' => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/>'],
        'quote-left' => ['mode' => 'fill', 'body' => '<path d="M6 17h3l2-4V7H5v6h3l-2 4zm8 0h3l2-4V7h-6v6h3l-2 4z"/>'],
        'play' => ['mode' => 'fill', 'body' => '<path d="M8 5v14l11-7z"/>'],
        'image' => ['mode' => 'stroke', 'body' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>'],
        'camera' => ['mode' => 'stroke', 'body' => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/>'],
        'paper-plane' => ['mode' => 'stroke', 'body' => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>'],
        'envelope' => ['mode' => 'stroke', 'body' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>'],
        'phone' => ['mode' => 'stroke', 'body' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>'],
        'location-dot' => ['mode' => 'stroke', 'body' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>'],
        'comments' => ['mode' => 'stroke', 'body' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>'],
        'dollar-sign' => ['mode' => 'stroke', 'body' => '<line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
        'sun' => ['mode' => 'stroke', 'body' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>'],
        'moon' => ['mode' => 'stroke', 'body' => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>'],

        // Brands & Socials (react-icons/fa6 & react-icons/si)
        'github' => ['mode' => 'fill', 'body' => '<path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2z"/>'],
        'linkedin' => ['mode' => 'fill', 'body' => '<path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>'],
        'twitter' => ['mode' => 'fill', 'body' => '<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>'],
        'facebook' => ['mode' => 'fill', 'body' => '<path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/>'],
        'instagram' => ['mode' => 'stroke', 'body' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>'],
        'youtube' => ['mode' => 'fill', 'body' => '<path d="M21.582 6.186a2.506 2.506 0 0 0-1.768-1.768C18.254 4 12 4 12 4s-6.254 0-7.814.418A2.506 2.506 0 0 0 2.418 6.186C2 7.746 2 12 2 12s0 4.254.418 5.814a2.506 2.506 0 0 0 1.768 1.768C5.746 20 12 20 12 20s6.254 0 7.814-.418a2.506 2.506 0 0 0 1.768-1.768C22 16.254 22 12 22 12s0-4.254-.418-5.814zM10 15.464V8.536L16 12l-6 3.464z"/>'],
        'dribbble' => ['mode' => 'stroke', 'body' => '<circle cx="12" cy="12" r="10"/><path d="M19.13 5.09C15.22 9.14 10 10.44 2.25 10.94"/><path d="M21.75 12.84c-6.62-1.41-12.14 1-16.38 6.32"/><path d="M8.56 2.75c4.37 6 6 9.42 8 17.72"/>'],
        'whatsapp' => ['mode' => 'fill', 'body' => '<path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.46 1.32 4.95L2 22l5.26-1.38a9.9 9.9 0 0 0 4.78 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm5.8 14.12c-.25.7-1.43 1.34-2 1.43-.52.08-1.18.11-1.91-.12-.44-.14-1.01-.33-1.73-.64-3.04-1.31-5.03-4.38-5.18-4.58-.15-.21-1.24-1.65-1.24-3.15s.78-2.23 1.06-2.54c.28-.3.6-.38.8-.38.2 0 .4 0 .58.01.19.01.44-.07.69.52.25.6.85 2.09.92 2.24.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.17-.32.39-.45.52-.15.15-.31.32-.13.62.18.3.79 1.31 1.7 2.12 1.17 1.04 2.16 1.37 2.46 1.52.3.15.48.13.66-.08.18-.21.75-.88.95-1.18.2-.3.4-.25.67-.15.28.1 1.75.83 2.05.98.3.15.5.22.58.35.08.12.08.72-.17 1.42z"/>'],
    ];

    /**
     * Alias mapping across FontAwesome, Bootstrap Icons, Boxicons, RemixIcon, Material, Lucide & Feather.
     *
     * @var array<string, string>
     */
    private const ALIASES = [
        'navicon' => 'bars',
        'hamburger' => 'bars',
        'reorder' => 'bars',
        'close' => 'xmark',
        'times' => 'xmark',
        'x' => 'xmark',
        'clear' => 'xmark',
        'house' => 'home',
        'arrow-forward' => 'arrow-right',
        'arrow-right-short' => 'arrow-right',
        'arrow-right-circle' => 'arrow-right',
        'arrow-back' => 'arrow-left',
        'arrow-up-short' => 'arrow-up',
        'arrow-down-short' => 'arrow-down',
        'up-right-from-square' => 'external-link',
        'box-arrow-up-right' => 'external-link',
        'open-in-new' => 'external-link',
        'angle-right' => 'chevron-right',
        'angle-left' => 'chevron-left',
        'angle-up' => 'chevron-up',
        'angle-down' => 'chevron-down',
        'caret-right' => 'chevron-right',
        'caret-down' => 'chevron-down',
        'check-circle' => 'circle-check',
        'check2-circle' => 'circle-check',
        'check-circle-fill' => 'circle-check',
        'badge-check' => 'circle-check',
        'done' => 'check',
        'verified' => 'circle-check',
        'info-circle' => 'circle-info',
        'exclamation-triangle' => 'triangle-exclamation',
        'warning' => 'triangle-exclamation',
        'question-circle' => 'circle-question',
        'help' => 'circle-question',
        'magnifying-glass' => 'search',
        'shield-halved' => 'shield',
        'shield-alt' => 'shield',
        'cog' => 'gear',
        'cogs' => 'gear',
        'settings' => 'gear',
        'sliders' => 'gear',
        'laptop' => 'laptop-code',
        'monitor' => 'desktop',
        'display' => 'desktop',
        'mobile-screen' => 'mobile',
        'smartphone' => 'mobile',
        'cpu' => 'microchip',
        'memory' => 'microchip',
        'earth-americas' => 'globe',
        'world' => 'globe',
        'tools' => 'wrench',
        'hammer' => 'wrench',
        'zap' => 'bolt',
        'flash' => 'bolt',
        'lightning' => 'bolt',
        'wand-magic-sparkles' => 'sparkles',
        'stars' => 'sparkles',
        'magic' => 'sparkles',
        'layers' => 'layer-group',
        'paint-brush' => 'palette',
        'paintbrush' => 'palette',
        'brush' => 'palette',
        'pen' => 'pencil',
        'edit' => 'pencil',
        'cube' => 'cube',
        'cubes' => 'cube',
        'box' => 'cube',
        'chart-line' => 'chart-line',
        'trending-up' => 'chart-line',
        'bar-chart' => 'chart-bar',
        'medal' => 'award',
        'certificate' => 'award',
        'mortar-board' => 'graduation-cap',
        'school' => 'graduation-cap',
        'book-open' => 'book',
        'suitcase' => 'briefcase',
        'work' => 'briefcase',
        'user-circle' => 'user',
        'person' => 'user',
        'user-group' => 'users',
        'people' => 'users',
        'bulb' => 'lightbulb',
        'target' => 'bullseye',
        'crosshairs' => 'bullseye',
        'heart-fill' => 'heart',
        'star-fill' => 'star',
        'flame' => 'fire',
        'time' => 'clock',
        'calendar-days' => 'calendar',
        'calendar-alt' => 'calendar',
        'event' => 'calendar',
        'tags' => 'tag',
        'folder-open' => 'folder',
        'file-alt' => 'file',
        'file-lines' => 'file',
        'file-code' => 'file',
        'document' => 'file',
        'photo' => 'image',
        'images' => 'image',
        'mail' => 'envelope',
        'email' => 'envelope',
        'paper-plane' => 'paper-plane',
        'send' => 'paper-plane',
        'phone-alt' => 'phone',
        'telephone' => 'phone',
        'call' => 'phone',
        'map-marker' => 'location-dot',
        'map-marker-alt' => 'location-dot',
        'map-pin' => 'location-dot',
        'pin' => 'location-dot',
        'place' => 'location-dot',
        'geo-alt' => 'location-dot',
        'comment' => 'comments',
        'chat' => 'comments',
        'message' => 'comments',
        'dollar' => 'dollar-sign',
        'x-twitter' => 'twitter',
        'twitter-x' => 'twitter',
        'square-twitter' => 'twitter',
        'facebook-f' => 'facebook',
        'square-facebook' => 'facebook',
        'linkedin-in' => 'linkedin',
        'square-linkedin' => 'linkedin',
        'square-github' => 'github',
        'behance' => 'palette',
    ];

    /**
     * Replace HTML icon placeholders with crisp inline React-Icon-compatible <svg> markup.
     */
    public function convertHtmlIconsToReactSvg(string $html): string
    {
        // 1. Convert <iconify-icon ...></iconify-icon>
        $html = preg_replace_callback('/<iconify-icon\b([^>]*)>\s*(?:<\/iconify-icon>)?/is', function (array $m) {
            $attrs = $this->parseAttributes($m[1]);
            $iconAttr = (string) ($attrs['icon'] ?? '');
            $resolved = $this->resolveIconKeyFromTokens([$iconAttr], (string) ($attrs['class'] ?? ''));
            return $this->renderReactSvg($resolved, $attrs);
        }, $html) ?? $html;

        // 2. Convert empty <i ...></i> (or whitespace only) with icon classes or data-lucide / data-feather
        $html = preg_replace_callback('/<i\b([^>]*)>\s*<\/i>/is', function (array $m) {
            $attrs = $this->parseAttributes($m[1]);
            $class = (string) ($attrs['class'] ?? '');
            $dataLucide = (string) ($attrs['data-lucide'] ?? '');
            $dataFeather = (string) ($attrs['data-feather'] ?? '');

            if (! $this->hasIconSignature($class) && $dataLucide === '' && $dataFeather === '') {
                return $m[0];
            }

            $tokens = array_filter([$dataLucide, $dataFeather]);
            $resolved = $this->resolveIconKeyFromTokens($tokens, $class);

            return $this->renderReactSvg($resolved, $attrs);
        }, $html) ?? $html;

        // 3. Convert <span class="material-icons...">ligature</span> or empty icon-class <span ...></span>
        $html = preg_replace_callback('/<span\b([^>]*)>([^<]*)<\/span>/is', function (array $m) {
            $attrs = $this->parseAttributes($m[1]);
            $class = (string) ($attrs['class'] ?? '');
            $inner = trim($m[2]);

            $isMaterial = preg_match('/\bmaterial-(?:icons|symbols)/i', $class) === 1;
            $hasDataAttr = ! empty($attrs['data-lucide']) || ! empty($attrs['data-feather']);

            if ($isMaterial && $inner !== '') {
                $resolved = $this->resolveIconKeyFromTokens([$inner], $class);
                return $this->renderReactSvg($resolved, $attrs);
            }

            if ($inner === '' && ($this->hasIconSignature($class) || $hasDataAttr)) {
                $tokens = array_filter([(string) ($attrs['data-lucide'] ?? ''), (string) ($attrs['data-feather'] ?? '')]);
                $resolved = $this->resolveIconKeyFromTokens($tokens, $class);
                return $this->renderReactSvg($resolved, $attrs);
            }

            return $m[0];
        }, $html) ?? $html;

        return $html;
    }

    private function hasIconSignature(string $class): bool
    {
        if (trim($class) === '') {
            return false;
        }

        return preg_match('/(?:^|\s)(?:fa|fas|far|fab|fal|fat|fad|fa-[a-z0-9-]+|bi|bi-[a-z0-9-]+|bx|bxs-[a-z0-9-]+|bxl-[a-z0-9-]+|bx-[a-z0-9-]+|ri-[a-z0-9-]+|ti|ti-[a-z0-9-]+|ph|ph-[a-z0-9-]+|lucide-[a-z0-9-]+|feather-[a-z0-9-]+|las|lar|lab|la-[a-z0-9-]+|ion-[a-z0-9-]+)(?=\s|$)/i', $class) === 1;
    }

    /**
     * @param array<int,string> $explicitTokens
     */
    private function resolveIconKeyFromTokens(array $explicitTokens, string $classAttr): string
    {
        $styleClasses = [
            'fa', 'fas', 'far', 'fab', 'fal', 'fat', 'fad', 'fa-solid', 'fa-regular', 'fa-brands',
            'fa-light', 'fa-thin', 'fa-duotone', 'fa-sharp', 'fa-fw', 'fa-spin', 'fa-pulse',
            'fa-xs', 'fa-sm', 'fa-lg', 'fa-xl', 'fa-2xl', 'fa-1x', 'fa-2x', 'fa-3x', 'fa-4x', 'fa-5x',
            'bi', 'bx', 'ti', 'ph', 'ph-bold', 'ph-fill', 'ph-duotone', 'las', 'lar', 'lab', 'la',
            'material-icons', 'material-icons-outlined', 'material-icons-round', 'material-symbols-outlined',
        ];

        $candidates = [];

        foreach ($explicitTokens as $tok) {
            $cleaned = strtolower(trim($tok));
            if (str_contains($cleaned, ':')) {
                $cleaned = substr($cleaned, strpos($cleaned, ':') + 1);
            }
            $cleaned = str_replace('_', '-', $cleaned);
            if ($cleaned !== '') {
                $candidates[] = $cleaned;
            }
        }

        foreach (preg_split('/\s+/', trim($classAttr)) ?: [] as $cls) {
            $low = strtolower(trim($cls));
            if ($low === '' || in_array($low, $styleClasses, true)) {
                continue;
            }
            if (preg_match('/^(?:fa|bi|bxs?|bxl|ri|ti|ph|lucide|feather|la|ion|icon)-([a-z0-9-]+)$/i', $low, $m)) {
                $name = $m[1];
                // Strip outline/fill/line variants used by Tabler/RemixIcon/Boxicons/Bootstrap
                $stripped = preg_replace('/-(?:line|fill|outline|outlined|solid|regular|duotone|bold|light|circle)$/i', '', $name) ?? $name;
                $candidates[] = $name;
                if ($stripped !== $name) {
                    $candidates[] = $stripped;
                }
            }
        }

        foreach ($candidates as $cand) {
            if (isset(self::ICONS[$cand])) {
                return $cand;
            }
            if (isset(self::ALIASES[$cand]) && isset(self::ICONS[self::ALIASES[$cand]])) {
                return self::ALIASES[$cand];
            }
        }

        // Semantic keyword heuristic fallback across candidate strings
        $joined = implode(' ', $candidates);
        $keywordMap = [
            'arrow-right' => ['next', 'forward', 'right'],
            'arrow-left' => ['prev', 'back', 'left'],
            'arrow-up' => ['top', 'up'],
            'arrow-down' => ['down'],
            'bars' => ['menu', 'nav', 'toggle', 'burger'],
            'code' => ['code', 'dev', 'html', 'script'],
            'laptop-code' => ['laptop', 'computer', 'coding'],
            'circle-check' => ['check', 'done', 'tick', 'verify', 'success'],
            'envelope' => ['mail', 'inbox', 'newsletter'],
            'phone' => ['phone', 'call', 'mobile'],
            'location-dot' => ['map', 'locat', 'address', 'pin'],
            'globe' => ['globe', 'web', 'earth', 'lang', 'internet'],
            'award' => ['award', 'prize', 'badge', 'cert'],
            'rocket' => ['rocket', 'launch', 'boost'],
            'bolt' => ['bolt', 'fast', 'power', 'electric'],
            'user' => ['user', 'profile', 'avatar', 'account'],
            'star' => ['star', 'rate', 'review'],
            'heart' => ['heart', 'love', 'like'],
            'calendar' => ['date', 'calendar', 'schedule'],
            'clock' => ['time', 'clock', 'hour'],
            'gear' => ['setting', 'config', 'cog'],
            'chart-line' => ['stat', 'analytic', 'chart', 'growth'],
            'search' => ['search', 'find', 'zoom'],
            'play' => ['play', 'watch', 'video'],
        ];

        foreach ($keywordMap as $iconKey => $needles) {
            foreach ($needles as $needle) {
                if (str_contains($joined, $needle)) {
                    return $iconKey;
                }
            }
        }

        return 'sparkles';
    }

    /**
     * @param array<string, string> $attrs
     */
    private function renderReactSvg(string $iconKey, array $attrs): string
    {
        $def = self::ICONS[$iconKey] ?? self::ICONS['sparkles'];
        $existingClass = trim((string) ($attrs['class'] ?? ''));
        // Strip legacy icon-font class names while preserving typography, margin, color, & spacing utilities
        $filteredClasses = array_filter(preg_split('/\s+/', $existingClass) ?: [], function (string $c) {
            return ! preg_match('/^(?:fa|fas|far|fab|fal|fat|fad|fa-[a-z0-9-]+|bi|bi-[a-z0-9-]+|bxs?|bxs?-[a-z0-9-]+|bxl-[a-z0-9-]+|ri-[a-z0-9-]+|ti|ti-[a-z0-9-]+|ph|ph-[a-z0-9-]+|material-(?:icons|symbols)(?:-[a-z]+)?|lucide-[a-z0-9-]+|feather-[a-z0-9-]+|las|lar|lab|la-[a-z0-9-]+)$/i', $c);
        });

        $classList = trim('react-icon-svg ' . implode(' ', $filteredClasses));
        $viewBox = $def['viewBox'] ?? '0 0 24 24';

        $styleExtra = 'display:inline-block;width:1em;height:1em;vertical-align:-0.125em;flex-shrink:0;';
        $existingStyle = trim((string) ($attrs['style'] ?? ''));
        $mergedStyle = $existingStyle !== '' ? rtrim($existingStyle, ';') . ';' . $styleExtra : $styleExtra;

        $attrStr = 'class="' . htmlspecialchars($classList, ENT_QUOTES, 'UTF-8') . '"'
            . ' style="' . htmlspecialchars($mergedStyle, ENT_QUOTES, 'UTF-8') . '"'
            . ' width="1em" height="1em"'
            . ' viewBox="' . $viewBox . '"'
            . ' aria-hidden="true"'
            . ' focusable="false"'
            . ' data-react-icon="' . htmlspecialchars($iconKey, ENT_QUOTES, 'UTF-8') . '"';

        if (! empty($attrs['id'])) {
            $attrStr .= ' id="' . htmlspecialchars($attrs['id'], ENT_QUOTES, 'UTF-8') . '"';
        }

        if ($def['mode'] === 'fill') {
            $paintAttrs = ' fill="currentColor" stroke="none"';
        } else {
            $paintAttrs = ' fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
        }

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" {$attrStr}{$paintAttrs}>{$def['body']}</svg>";
    }

    /**
     * Parse simple HTML attributes from a tag header into lowercase key -> decoded value map.
     *
     * @return array<string, string>
     */
    private function parseAttributes(string $attrSegment): array
    {
        $attrs = [];
        if (preg_match_all('/([a-zA-Z0-9_:-]+)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'=<>`]+)))?/', $attrSegment, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $key = strtolower($m[1]);
                $val = $m[2] ?? ($m[3] ?? ($m[4] ?? ''));
                $attrs[$key] = html_entity_decode($val, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }

        return $attrs;
    }
}
