/**
 * NeonPulse Child Theme — main.js
 * Handles: mobile nav toggle, scroll-reveal animations, accessible interactions
 */

( function () {
  'use strict';

  // ── Mobile Navigation Toggle ─────────────────────────────────────────────
  const menuToggle = document.querySelector( '.menu-toggle' );
  const nav        = document.querySelector( '.main-navigation' );

  if ( menuToggle && nav ) {
    menuToggle.addEventListener( 'click', function () {
      const expanded = this.getAttribute( 'aria-expanded' ) === 'true';
      this.setAttribute( 'aria-expanded', String( ! expanded ) );
      nav.classList.toggle( 'toggled' );
    } );

    // Close nav when clicking outside
    document.addEventListener( 'click', function ( e ) {
      if ( nav.classList.contains( 'toggled' ) &&
           ! nav.contains( e.target ) &&
           e.target !== menuToggle ) {
        nav.classList.remove( 'toggled' );
        menuToggle.setAttribute( 'aria-expanded', 'false' );
      }
    } );

    // Close nav on Escape key
    document.addEventListener( 'keydown', function ( e ) {
      if ( e.key === 'Escape' && nav.classList.contains( 'toggled' ) ) {
        nav.classList.remove( 'toggled' );
        menuToggle.setAttribute( 'aria-expanded', 'false' );
        menuToggle.focus();
      }
    } );
  }

  // ── Scroll Reveal ────────────────────────────────────────────────────────
  const revealEls = document.querySelectorAll( '.reveal' );

  if ( revealEls.length && 'IntersectionObserver' in window ) {
    const observer = new IntersectionObserver(
      function ( entries ) {
        entries.forEach( function ( entry ) {
          if ( entry.isIntersecting ) {
            entry.target.classList.add( 'visible' );
            observer.unobserve( entry.target );
          }
        } );
      },
      { threshold: 0.15 }
    );
    revealEls.forEach( function ( el ) { observer.observe( el ); } );
  } else {
    // Fallback: show all immediately (no animation — better for accessibility)
    revealEls.forEach( function ( el ) { el.classList.add( 'visible' ); } );
  }

  // ── Respect prefers-reduced-motion ───────────────────────────────────────
  const motionQuery = window.matchMedia( '(prefers-reduced-motion: reduce)' );

  function handleReducedMotion( mq ) {
    if ( mq.matches ) {
      document.documentElement.style.setProperty( '--transition-speed', '0s' );
      // Instantly reveal all animated elements
      document.querySelectorAll( '.reveal' ).forEach( function ( el ) {
        el.style.transition = 'none';
        el.classList.add( 'visible' );
      } );
    }
  }

  handleReducedMotion( motionQuery );
  motionQuery.addEventListener( 'change', handleReducedMotion );

  // ── Current year in footer ────────────────────────────────────────────────
  const yearEl = document.querySelector( '.footer-year' );
  if ( yearEl ) {
    yearEl.textContent = new Date().getFullYear();
  }

} )();
