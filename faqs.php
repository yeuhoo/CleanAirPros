<?php
/**
 * FAQs Page
 *
 * @package hscustomtheme
 */
get_header(); ?>

<section class="service-hero-section" style="padding-bottom: 1.5rem;">
    <div class="container">
        <div class="service-hero-content">
            <h1 class="service-hero-title text-3xl sm:text-4xl leading-tight">Frequently Asked Questions</h1>
            <p class="service-hero-subtitle">Answers to common questions about our chimney, fireplace, and air duct services.</p>
        </div>
    </div>
</section>

<section class="service-content-section" style="margin-top: 0.5rem;">
    <div class="container">
        <div class="service-content-wrapper">
            <div class="service-main-content">
                <div id="accordion-card" data-accordion="collapse" class="space-y-2">

                    <div class="faq-group">
                        <h2 id="accordion-card-heading-1">
                            <button
                                type="button"
                                class="faq-toggle flex items-center justify-between w-full p-3 font-bold text-base text-neutral-900 text-left rounded-lg border border-neutral-200 hover:bg-neutral-50 gap-3 [&[aria-expanded='true']]:rounded-b-none"
                                data-accordion-target="#accordion-card-body-1"
                                aria-expanded="true"
                                aria-controls="accordion-card-body-1"
                            >
                                <span>Chimney Cleaning</span>
                                <svg data-accordion-icon class="faq-icon w-4 h-4 rotate-180 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                </svg>
                            </button>
                        </h2>
                        <div
                            id="accordion-card-body-1"
                            class="faq-panel border border-t-0 border-neutral-200 rounded-b-lg"
                            aria-labelledby="accordion-card-heading-1"
                        >
                            <div class="p-4">
                                <!-- Sub-accordion 1 -->
                                <div class="sub-accordion-group -mt-px">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-1-1" aria-expanded="false" aria-controls="sub-accordion-body-1-1">
                                            <span>How often should I get my chimney cleaned?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-1-1" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">For optimal safety and performance, your chimney should be professionally cleaned once a year, ideally before the heating season.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 2 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-1-2" aria-expanded="false" aria-controls="sub-accordion-body-1-2">
                                            <span>What are the signs my chimney needs cleaning?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-1-2" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Common signs include strong fireplace odors, smoke entering your home, slow-burning fires, visible soot buildup, or animal noises in the chimney.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 3 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-1-3" aria-expanded="false" aria-controls="sub-accordion-body-1-3">
                                            <span>Why is chimney cleaning important?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-1-3" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Chimney cleaning removes creosote, a highly flammable substance that causes chimney fires, and ensures proper ventilation to prevent carbon monoxide buildup.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 4 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-1-4" aria-expanded="false" aria-controls="sub-accordion-body-1-4">
                                            <span>How long does a chimney cleaning take?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-1-4" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">A standard chimney sweep takes 45–90 minutes, depending on the amount of soot and creosote.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 5 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-1-5" aria-expanded="false" aria-controls="sub-accordion-body-1-5">
                                            <span>Do gas fireplaces need chimney cleaning?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-1-5" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Yes. Even gas fireplaces need annual inspections to check for blockages, debris, and venting issues.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="faq-group">
                        <h2 id="accordion-card-heading-2">
                            <button
                                type="button"
                                class="faq-toggle flex items-center justify-between w-full p-3 font-bold text-base text-neutral-900 text-left rounded-lg border border-neutral-200 hover:bg-neutral-50 gap-3 [&[aria-expanded='true']]:rounded-b-none"
                                data-accordion-target="#accordion-card-body-2"
                                aria-expanded="false"
                                aria-controls="accordion-card-body-2"
                            >
                                <span>Airduct Cleaning</span>
                                <svg data-accordion-icon class="faq-icon w-4 h-4 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                </svg>
                            </button>
                        </h2>
                        <div
                            id="accordion-card-body-2"
                            class="faq-panel hidden border border-t-0 border-neutral-200 rounded-b-lg"
                            aria-labelledby="accordion-card-heading-2"
                        >
                            <div class="p-4">
                                <!-- Sub-accordion 1 -->
                                <div class="sub-accordion-group -mt-px">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-2-1" aria-expanded="false" aria-controls="sub-accordion-body-2-1">
                                            <span>How often should I have my air ducts cleaned?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-2-1" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Air ducts should be cleaned every 2–3 years, or sooner if you have pets, allergies, or recent home renovations.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 2 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-2-2" aria-expanded="false" aria-controls="sub-accordion-body-2-2">
                                            <span>What are the signs my air ducts need cleaning?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-2-2" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Indicators include dust around vents, musty odors, increased allergies, uneven airflow, and visible debris in the ductwork.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 3 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-2-3" aria-expanded="false" aria-controls="sub-accordion-body-2-3">
                                            <span>Does air duct cleaning improve indoor air quality?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-2-3" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Yes. Cleaning removes dust, allergens, pet hair, mold spores, and contaminants that circulate through your home's HVAC system.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 4 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-2-4" aria-expanded="false" aria-controls="sub-accordion-body-2-4">
                                            <span>How long does professional air duct cleaning take?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-2-4" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Most homes require 2–4 hours, depending on the size of the HVAC system and number of vents.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 5 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-2-5" aria-expanded="false" aria-controls="sub-accordion-body-2-5">
                                            <span>Can dirty air ducts increase my energy bills?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-2-5" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Absolutely. Blocked ducts make your HVAC system work harder, increasing energy use and reducing efficiency.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="faq-group">
                        <h2 id="accordion-card-heading-3">
                            <button
                                type="button"
                                class="faq-toggle flex items-center justify-between w-full p-3 font-bold text-base text-neutral-900 text-left rounded-lg border border-neutral-200 hover:bg-neutral-50 gap-3 [&[aria-expanded='true']]:rounded-b-none"
                                data-accordion-target="#accordion-card-body-3"
                                aria-expanded="false"
                                aria-controls="accordion-card-body-3"
                            >
                                <span>Dryer Vent Cleaning</span>
                                <svg data-accordion-icon class="faq-icon w-4 h-4 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                </svg>
                            </button>
                        </h2>
                        <div
                            id="accordion-card-body-3"
                            class="faq-panel hidden border border-t-0 border-neutral-200 rounded-b-lg"
                            aria-labelledby="accordion-card-heading-3"
                        >
                            <div class="p-4">
                                <!-- Sub-accordion 1 -->
                                <div class="sub-accordion-group -mt-px">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-3-1" aria-expanded="false" aria-controls="sub-accordion-body-3-1">
                                            <span>How often should I clean my dryer vent?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-3-1" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Dryer vents should be cleaned once a year, or every 6 months for heavy usage or large households.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 2 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-3-2" aria-expanded="false" aria-controls="sub-accordion-body-3-2">
                                            <span>What are the signs of a clogged dryer vent?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-3-2" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Long drying times, a hot dryer exterior, burning smells, and excessive lint buildup are the most common warning signs.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 3 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-3-3" aria-expanded="false" aria-controls="sub-accordion-body-3-3">
                                            <span>Can a dirty dryer vent cause a fire?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-3-3" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Yes. Lint is extremely flammable, making dryer vent cleaning one of the most important home safety services.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 4 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-3-4" aria-expanded="false" aria-controls="sub-accordion-body-3-4">
                                            <span>How long does dryer vent cleaning take?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-3-4" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">A professional cleaning typically takes 30–60 minutes.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-accordion 5 -->
                                <div class="sub-accordion-group">
                                    <h3>
                                        <button type="button" class="sub-accordion-toggle flex items-center justify-between w-full p-2.5 font-medium text-xs text-neutral-900 text-left rounded border border-neutral-200 hover:bg-neutral-50 gap-2" data-sub-accordion-target="#sub-accordion-body-3-5" aria-expanded="false" aria-controls="sub-accordion-body-3-5">
                                            <span>Will dryer vent cleaning make my dryer work better?</span>
                                            <svg class="sub-accordion-icon w-3.5 h-3.5 shrink-0 transition-transform duration-200 text-neutral-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="sub-accordion-body-3-5" class="hidden border border-t-0 border-neutral-200 rounded-b">
                                        <div class="p-3">
                                            <p class="text-xs font-medium text-neutral-600">Yes. It improves airflow, reduces drying time, lowers energy consumption, and extends the life of your dryer.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Main accordion toggles
    const toggles = document.querySelectorAll('.faq-toggle');
    toggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            const panelId = toggle.getAttribute('aria-controls');
            const panel = document.getElementById(panelId);
            const icon = toggle.querySelector('.faq-icon');

            toggle.setAttribute('aria-expanded', String(!expanded));
            panel.classList.toggle('hidden', expanded);
            panel.classList.toggle('block', !expanded);
            icon.classList.toggle('rotate-180', !expanded);

            // Close others (accordion behavior)
            if (!expanded) {
                toggles.forEach((other) => {
                    if (other !== toggle) {
                        const otherPanel = document.getElementById(other.getAttribute('aria-controls'));
                        const otherIcon = other.querySelector('.faq-icon');
                        other.setAttribute('aria-expanded', 'false');
                        otherPanel.classList.add('hidden');
                        otherPanel.classList.remove('block');
                        otherIcon.classList.remove('rotate-180');
                    }
                });
            }
        });
    });

    // Sub-accordion toggles
    const subToggles = document.querySelectorAll('.sub-accordion-toggle');
    subToggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            const panelId = toggle.getAttribute('aria-controls');
            const panel = document.getElementById(panelId);
            const icon = toggle.querySelector('.sub-accordion-icon');

            toggle.setAttribute('aria-expanded', String(!expanded));
            panel.classList.toggle('hidden', expanded);
            panel.classList.toggle('block', !expanded);
            icon.classList.toggle('rotate-180', !expanded);
        });
    });
});
</script>

<?php get_footer(); ?>

