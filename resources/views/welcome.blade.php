<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Barangay Portal') }}</title>
        <meta
            name="description"
            content="A modern digital front door for barangay services, announcements, records, and community coordination."
        >
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|plus-jakarta-sans:500,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="page-shell">
            <div class="page-glow page-glow-left"></div>
            <div class="page-glow page-glow-right"></div>

            <header class="site-header">
                <a href="/" class="brand-mark">
                    <img src="{{ asset('images/logo.png') }}" class="brand-seal" alt="Barangay Logo">
                    <span>
                        <strong>Barangay Bactad East Portal</strong>
                        <small>Barangay Bactad East, Urdaneta City</small>
                    </span>
                </a>

                <nav class="site-nav">
                    <a href="#council">Barangay Council</a>
                    <a href="#services">Services</a>
                    <a href="#about">About</a>
                    <a href="#contact">Contact</a>
                    <a href="{{ route('resident.portal') }}" class="nav-cta">Resident Portal</a>
                    <a href="{{ route('admin.login') }}" class="btn btn-secondary">Officer Login</a>
                </nav>
            </header>

            <main>
                <section class="hero-section">
                    <div class="hero-copy">
                        <p class="eyebrow">Official Barangay Information Portal</p>
                        <h1>Barangay Bactad East, Urdaneta City</h1>
                        <p class="hero-text">
                            Access barangay services, document requests, public announcements, and official directory information in one modern portal.
                        </p>

                        <div class="hero-actions">
                            <a href="{{ route('resident.portal') }}" class="btn btn-primary">Open resident side</a>
                            <a href="{{ route('admin.login') }}" class="btn btn-secondary">Admin login</a>
                        </div>

                        <ul class="hero-metrics">
                            <li>
                                <strong>24/7</strong>
                                <span>Access to announcements and service information</span>
                            </li>
                            <li>
                                <strong>9 Roles</strong>
                                <span>Structured access for barangay leadership and staff</span>
                            </li>
                            <li>
                                <strong>1 Portal</strong>
                                <span>A single source of truth for residents and officers</span>
                            </li>
                        </ul>
                    </div>

                    <div class="hero-panel">
                        <div class="status-card">
                            <span class="status-badge">Live community desk</span>
                            <h2>Citizen-facing operations, organized.</h2>
                            <p>
                                Centralize requests, publish notices, and prepare the platform for secure, role-based workflows
                                across the barangay.
                            </p>
                        </div>

                        <div class="feature-stack">
                            <article class="feature-card feature-card-accent">
                                <span>Announcements</span>
                                <strong>Post urgent notices and local updates with clarity.</strong>
                            </article>
                            <article class="feature-card">
                                <span>Requests</span>
                                <strong>Prepare document and service request flows residents can follow easily.</strong>
                            </article>
                            <article class="feature-card">
                                <span>Governance</span>
                                <strong>Support accountable access for barangay officials and office staff.</strong>
                            </article>
                        </div>
                    </div>
                </section>

                <section id="council" class="content-section">
                    <div class="section-heading">
                        <p class="eyebrow">Official Directory</p>
                        <h2>Barangay Council</h2>
                        <p class="section-copy">
                            Meet the officials of Barangay Bactad East, including the Sangguniang Kabataan Chairperson.
                        </p>
                    </div>

                    <div class="service-grid">
                        <article class="service-card">
                            <h3>Punong Barangay</h3>
                            <p>Barangay Captain / Barangay Chairperson</p>
                        </article>

                        <article class="service-card">
                            <h3>Barangay Kagawad</h3>
                            <p>7 council members</p>
                        </article>

                        <article class="service-card">
                            <h3>SK Chairperson</h3>
                            <p>Youth representative in the barangay council</p>
                        </article>

                        <article class="service-card">
                            <h3>Barangay Secretary</h3>
                            <p>Records and documentation office</p>
                        </article>

                        <article class="service-card">
                            <h3>Barangay Treasurer</h3>
                            <p>Finance and treasury office</p>
                        </article>
                    </div>
                </section>

                <section id="system" class="content-section">
                    <div class="section-heading">
                        <p class="eyebrow">Live system access</p>
                        <h2>Use the actual working modules from the homepage.</h2>
                    </div>

                    <div class="service-grid service-grid-system">
                        <article class="service-card service-card-link">
                            <span class="service-kicker">Residents</span>
                            <h3>{{ $stats['residents'] }} total resident records</h3>
                            <p>Open the resident registry, search profiles, and manage barangay resident information.</p>
                            <a href="{{ route('admin.residents.index') }}" class="inline-link">Go to Residents</a>
                        </article>

                        <article class="service-card service-card-link">
                            <span class="service-kicker">Documents</span>
                            <h3>{{ $stats['documents'] }} total document requests</h3>
                            <p>View the request workflow, process approvals, and track released documents.</p>
                            <a href="{{ route('admin.documents.index') }}" class="inline-link">Go to Documents</a>
                        </article>

                        <article class="service-card service-card-link">
                            <span class="service-kicker">Queue</span>
                            <h3>{{ $stats['pending_documents'] }} pending document requests</h3>
                            <p>Use the system as an operations dashboard entry point instead of a disconnected landing screen.</p>
                            <a href="{{ route('admin.documents.index', ['status' => 'pending']) }}" class="inline-link">Open Pending Queue</a>
                        </article>
                    </div>
                </section>

                <section id="services" class="content-section">
                    <div class="section-heading">
                        <p class="eyebrow">Core modules</p>
                        <h2>Built for the real flow of local government work.</h2>
                    </div>

                    <div class="service-grid">
                        <article class="service-card">
                            <h3>Resident information</h3>
                            <p>Present clear entry points for barangay records, household details, and community updates.</p>
                        </article>
                        <article class="service-card">
                            <h3>Document requests</h3>
                            <p>Prepare a scalable base for certificates, endorsements, and status tracking.</p>
                        </article>
                        <article class="service-card">
                            <h3>Office coordination</h3>
                            <p>Separate access by role so staff and officials only see the actions relevant to them.</p>
                        </article>
                    </div>
                </section>                

                <section id="about" class="content-section split-section">
                    <div>
                        <p class="eyebrow">Why this matters</p>
                        <h2>A cleaner public interface builds trust.</h2>
                        <p class="section-copy">
                            Residents should not need to guess where to start. This landing page gives the portal a proper civic
                            identity and creates a foundation for future service flows, dashboards, and authenticated modules.
                        </p>
                    </div>

                    <div class="timeline-card">
                        <div>
                            <span>Step 01</span>
                            <strong>Inform</strong>
                            <p>Surface the latest barangay notices and guidance.</p>
                        </div>
                        <div>
                            <span>Step 02</span>
                            <strong>Direct</strong>
                            <p>Guide residents into the right service or office quickly.</p>
                        </div>
                        <div>
                            <span>Step 03</span>
                            <strong>Secure</strong>
                            <p>Layer in authentication and role-based actions as the system grows.</p>
                        </div>
                    </div>
                </section>
            </main>

            <footer id="contact" class="site-footer">
                <div>
                    <strong>{{ config('app.name', 'Barangay Portal') }}</strong>
                    <p>Professional digital infrastructure for barangay operations and public service delivery.</p>
                </div>
                <a href="mailto:hello@barangay-portal.local">hello@barangay-portal.local</a>
            </footer>
        </div>
    </body>
</html>
