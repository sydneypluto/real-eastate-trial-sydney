/**
 * Real Estate Trial — main.js
 * Minimal vanilla JS for interactions. No framework dependency.
 */

(function () {
    'use strict';

    // Mobile menu toggle
    const toggle = document.getElementById( 'mobile-menu-toggle' );
    if ( toggle ) {
        toggle.addEventListener( 'click', () => {
            // Stub — would render mobile nav drawer here
            alert( 'Mobile nav would open here. Stubbed for the trial submission.' );
        } );
    }

    // Smooth-scroll for anchor links
    document.querySelectorAll( 'a[href^="#"]' ).forEach( anchor => {
        anchor.addEventListener( 'click', e => {
            const target = document.querySelector( anchor.getAttribute( 'href' ) );
            if ( target ) {
                e.preventDefault();
                target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
            }
        } );
    } );
} )();
