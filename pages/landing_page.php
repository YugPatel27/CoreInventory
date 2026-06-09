<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CoreInventory - Smart Inventory Management</title>
<?php include __DIR__ . '/../components/favicon_off.php'; ?>

<script src="https://cdn.tailwindcss.com"></script>

<style>
    html { scroll-behavior: smooth; }
    body {
        background:
            radial-gradient(circle at top left, rgba(59, 130, 246, 0.18), transparent 30%),
            radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.14), transparent 28%),
            #f8fafc;
        color: #0f172a;
    }

    .glass {
        background: rgba(255, 255, 255, 0.72);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 24px 70px rgba(15, 23, 42, 0.09);
    }

    .feature-card,
    .info-card,
    .step-card {
        transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
    }

    .feature-card:hover,
    .info-card:hover,
    .step-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 50px rgba(15, 23, 42, 0.12);
    }

    .btn {
        transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    .reveal {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity 700ms ease, transform 700ms ease;
    }

    .reveal.show {
        opacity: 1;
        transform: translateY(0);
    }

    .subtle-grid {
        background-image:
            linear-gradient(rgba(148, 163, 184, 0.09) 1px, transparent 1px),
            linear-gradient(90deg, rgba(148, 163, 184, 0.09) 1px, transparent 1px);
        background-size: 28px 28px;
    }
</style>
</head>

<body>
<nav class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/80 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
        <a href="#home" class="flex items-center gap-3 font-extrabold text-lg sm:text-xl text-slate-900">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 text-white shadow-lg">CI</span>
            <span>CoreInventory</span>
        </a>

        <div class="hidden lg:flex items-center gap-8 text-sm font-semibold text-slate-600">
            <a href="#features" class="hover:text-blue-600">Features</a>
            <a href="#workflow" class="hover:text-blue-600">How It Works</a>
            <a href="#modules" class="hover:text-blue-600">Modules</a>
            <a href="#benefits" class="hover:text-blue-600">Benefits</a>
            <a href="#faq" class="hover:text-blue-600">FAQ</a>
        </div>

        <div class="flex items-center gap-3">
            <?php if(isset($_SESSION['user_id'])) { ?>
                <a href="dashboard.php" class="btn hidden sm:inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:border-slate-300 hover:bg-slate-50">Dashboard</a>
                <a href="logout.php" class="btn inline-flex items-center rounded-xl bg-red-500 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-red-200 hover:bg-red-600">Logout</a>
            <?php } else { ?>
                <a href="login.php" class="btn hidden sm:inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:border-slate-300 hover:bg-slate-50">Login</a>
                <a href="signup.php" class="btn inline-flex items-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-200 hover:bg-blue-700">Get Started</a>
            <?php } ?>
        </div>
    </div>
</nav>

<main>
    <section id="home" class="relative overflow-hidden">
        <div class="absolute inset-0 subtle-grid opacity-60"></div>
        <div class="max-w-7xl mx-auto px-6 py-16 lg:py-24 relative">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="reveal">
                    <div class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                        <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                        Real-time warehouse control
                    </div>
                    <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-slate-950 leading-tight">
                        Run inventory with fewer mistakes and faster decisions.
                    </h1>
                    <p class="mt-6 text-lg text-slate-600 max-w-2xl">
                        CoreInventory helps teams manage products, receipts, deliveries, transfers, stock adjustments, and warehouse activity from one clean dashboard.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row gap-4">
                        <?php if(isset($_SESSION['user_id'])) { ?>
                            <a href="dashboard.php" class="btn inline-flex justify-center rounded-2xl bg-slate-900 px-6 py-4 text-white font-semibold shadow-lg shadow-slate-300 hover:bg-slate-800">Open Dashboard</a>
                        <?php } else { ?>
                            <a href="login.php" class="btn inline-flex justify-center rounded-2xl bg-slate-900 px-6 py-4 text-white font-semibold shadow-lg shadow-slate-300 hover:bg-slate-800">Sign In</a>
                            <a href="signup.php" class="btn inline-flex justify-center rounded-2xl border border-slate-200 bg-white px-6 py-4 text-slate-800 font-semibold hover:bg-slate-50">Create Account</a>
                        <?php } ?>
                    </div>

                    <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="info-card rounded-2xl bg-white/90 p-4 shadow-sm border border-slate-100">
                            <div class="text-2xl font-black text-slate-900">5+</div>
                            <div class="text-sm text-slate-500">Core modules in one app</div>
                        </div>
                        <div class="info-card rounded-2xl bg-white/90 p-4 shadow-sm border border-slate-100">
                            <div class="text-2xl font-black text-slate-900">24/7</div>
                            <div class="text-sm text-slate-500">Visibility into stock flow</div>
                        </div>
                        <div class="info-card rounded-2xl bg-white/90 p-4 shadow-sm border border-slate-100">
                            <div class="text-2xl font-black text-slate-900">1</div>
                            <div class="text-sm text-slate-500">Unified workflow</div>
                        </div>
                    </div>
                </div>

                <div class="reveal lg:pl-8">
                    <div class="glass rounded-[2rem] p-6 lg:p-8 border border-white/70">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Inventory overview</p>
                                <h2 class="text-2xl font-bold text-slate-900 mt-1">Warehouse control center</h2>
                            </div>
                            <div class="rounded-2xl bg-blue-600 text-white px-4 py-2 text-sm font-semibold shadow-lg shadow-blue-200">Live</div>
                        </div>

                        <div class="mt-6 grid sm:grid-cols-2 gap-4">
                            <div class="rounded-2xl bg-slate-900 text-white p-5">
                                <p class="text-sm text-slate-300">Total products</p>
                                <p class="mt-2 text-4xl font-black">2,480</p>
                                <p class="mt-2 text-sm text-slate-300">Cataloged items across categories</p>
                            </div>
                            <div class="rounded-2xl bg-white p-5 border border-slate-100">
                                <p class="text-sm text-slate-500">Pending actions</p>
                                <p class="mt-2 text-4xl font-black text-blue-600">18</p>
                                <p class="mt-2 text-sm text-slate-500">Receipts, transfers, and deliveries</p>
                            </div>
                            <div class="rounded-2xl bg-white p-5 border border-slate-100">
                                <p class="text-sm text-slate-500">Low-stock alerts</p>
                                <p class="mt-2 text-4xl font-black text-amber-500">07</p>
                                <p class="mt-2 text-sm text-slate-500">Items need replenishment</p>
                            </div>
                            <div class="rounded-2xl bg-emerald-50 p-5 border border-emerald-100">
                                <p class="text-sm text-emerald-700">Audit accuracy</p>
                                <p class="mt-2 text-4xl font-black text-emerald-600">98%</p>
                                <p class="mt-2 text-sm text-emerald-700">Better stock reconciliation</p>
                            </div>
                        </div>

                        <div class="mt-6 rounded-2xl bg-slate-50 border border-slate-100 p-5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-500">Current status</p>
                                    <p class="text-lg font-bold text-slate-900">Stock movement monitored in one place</p>
                                </div>
                                <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 reveal">
                <div class="rounded-2xl bg-white p-5 border border-slate-200/70 shadow-sm">
                    <div class="text-sm font-semibold text-slate-500">Products</div>
                    <div class="mt-2 text-3xl font-black text-slate-900">Create, edit, and search</div>
                </div>
                <div class="rounded-2xl bg-white p-5 border border-slate-200/70 shadow-sm">
                    <div class="text-sm font-semibold text-slate-500">Receipts</div>
                    <div class="mt-2 text-3xl font-black text-slate-900">Track incoming stock</div>
                </div>
                <div class="rounded-2xl bg-white p-5 border border-slate-200/70 shadow-sm">
                    <div class="text-sm font-semibold text-slate-500">Transfers</div>
                    <div class="mt-2 text-3xl font-black text-slate-900">Move items by warehouse</div>
                </div>
                <div class="rounded-2xl bg-white p-5 border border-slate-200/70 shadow-sm">
                    <div class="text-sm font-semibold text-slate-500">Audit logs</div>
                    <div class="mt-2 text-3xl font-black text-slate-900">Review every action</div>
                </div>
            </div>
        </div>
    </section>

    <section id="problems" class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6">
            <div class="reveal text-center max-w-3xl mx-auto">
                <p class="text-sm font-bold uppercase tracking-[0.24em] text-blue-600">Why teams switch</p>
                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-950">Common inventory problems CoreInventory is built to fix</h2>
                <p class="mt-4 text-slate-600 text-lg">
                    Traditional spreadsheets and manual logs create blind spots. This page explains how the app replaces them with a structured workflow.
                </p>
            </div>

            <div class="mt-12 grid md:grid-cols-2 xl:grid-cols-4 gap-6">
                <div class="feature-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <div class="h-12 w-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center font-black">1</div>
                    <h3 class="mt-5 text-xl font-bold text-slate-900">Manual registers</h3>
                    <p class="mt-3 text-slate-600">Paper-based tracking makes it easy to miss entries, duplicate counts, or lose history.</p>
                </div>
                <div class="feature-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <div class="h-12 w-12 rounded-2xl bg-cyan-50 text-cyan-700 flex items-center justify-center font-black">2</div>
                    <h3 class="mt-5 text-xl font-bold text-slate-900">Spreadsheet drift</h3>
                    <p class="mt-3 text-slate-600">When multiple people edit files, stock values can become inconsistent across versions.</p>
                </div>
                <div class="feature-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <div class="h-12 w-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center font-black">3</div>
                    <h3 class="mt-5 text-xl font-bold text-slate-900">Stock mismatch</h3>
                    <p class="mt-3 text-slate-600">Physical counts, receipts, and deliveries can fall out of sync without reconciliation tools.</p>
                </div>
                <div class="feature-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <div class="h-12 w-12 rounded-2xl bg-rose-50 text-rose-700 flex items-center justify-center font-black">4</div>
                    <h3 class="mt-5 text-xl font-bold text-slate-900">Slow operations</h3>
                    <p class="mt-3 text-slate-600">Without clear workflows, teams spend too much time checking statuses and fixing errors.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-20 lg:py-28 bg-slate-950 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-25" style="background: radial-gradient(circle at top right, rgba(14,165,233,0.35), transparent 30%), radial-gradient(circle at bottom left, rgba(59,130,246,0.30), transparent 25%);"></div>
        <div class="max-w-7xl mx-auto px-6 relative">
            <div class="reveal text-center max-w-3xl mx-auto">
                <p class="text-sm font-bold uppercase tracking-[0.24em] text-cyan-300">Core features</p>
                <h2 class="mt-4 text-3xl sm:text-4xl font-black">Everything in the stock lifecycle, explained</h2>
                <p class="mt-4 text-slate-300 text-lg">
                    Each module works together to keep the warehouse team aligned from product creation through final movement.
                </p>
            </div>

            <div class="mt-12 grid md:grid-cols-2 xl:grid-cols-3 gap-6">
                <div class="feature-card reveal rounded-3xl bg-white/95 text-slate-900 p-7 border border-white/70">
                    <p class="text-sm font-bold text-blue-600">01</p>
                    <h3 class="mt-3 text-xl font-black">Product Management</h3>
                    <p class="mt-3 text-slate-600">Create products with SKU, category, unit, and searchable details so your catalog stays organized.</p>
                </div>
                <div class="feature-card reveal rounded-3xl bg-white/95 text-slate-900 p-7 border border-white/70">
                    <p class="text-sm font-bold text-blue-600">02</p>
                    <h3 class="mt-3 text-xl font-black">Incoming Stock</h3>
                    <p class="mt-3 text-slate-600">Record receipts from suppliers and know exactly when products enter the warehouse.</p>
                </div>
                <div class="feature-card reveal rounded-3xl bg-white/95 text-slate-900 p-7 border border-white/70">
                    <p class="text-sm font-bold text-blue-600">03</p>
                    <h3 class="mt-3 text-xl font-black">Delivery Orders</h3>
                    <p class="mt-3 text-slate-600">Track outgoing shipments with customer and status details for clean dispatch tracking.</p>
                </div>
                <div class="feature-card reveal rounded-3xl bg-white/95 text-slate-900 p-7 border border-white/70">
                    <p class="text-sm font-bold text-blue-600">04</p>
                    <h3 class="mt-3 text-xl font-black">Internal Transfers</h3>
                    <p class="mt-3 text-slate-600">Move inventory between locations without losing visibility of where items went.</p>
                </div>
                <div class="feature-card reveal rounded-3xl bg-white/95 text-slate-900 p-7 border border-white/70">
                    <p class="text-sm font-bold text-blue-600">05</p>
                    <h3 class="mt-3 text-xl font-black">Stock Adjustments</h3>
                    <p class="mt-3 text-slate-600">Correct counts when physical stock differs from records and keep an audit-friendly trail.</p>
                </div>
                <div class="feature-card reveal rounded-3xl bg-white/95 text-slate-900 p-7 border border-white/70">
                    <p class="text-sm font-bold text-blue-600">06</p>
                    <h3 class="mt-3 text-xl font-black">Multi-Warehouse</h3>
                    <p class="mt-3 text-slate-600">Manage multiple storage locations from one interface instead of juggling separate sheets.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="workflow" class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <div class="reveal">
                    <p class="text-sm font-bold uppercase tracking-[0.24em] text-blue-600">How it works</p>
                    <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-950">A simple workflow from item creation to stock movement</h2>
                    <p class="mt-4 text-lg text-slate-600">
                        The app follows a clear path so your team always knows what to do next, which screen to use, and what the status means.
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="step-card rounded-2xl bg-white p-5 border border-slate-200/70 shadow-sm flex gap-4">
                            <div class="h-12 w-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-black">1</div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Create the master data</h3>
                                <p class="text-slate-600 mt-1">Add products, categories, and warehouses so your inventory structure is ready.</p>
                            </div>
                        </div>
                        <div class="step-card rounded-2xl bg-white p-5 border border-slate-200/70 shadow-sm flex gap-4">
                            <div class="h-12 w-12 rounded-2xl bg-cyan-600 text-white flex items-center justify-center font-black">2</div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Log incoming and outgoing movement</h3>
                                <p class="text-slate-600 mt-1">Use receipts, deliveries, and transfers to reflect real-world stock changes.</p>
                            </div>
                        </div>
                        <div class="step-card rounded-2xl bg-white p-5 border border-slate-200/70 shadow-sm flex gap-4">
                            <div class="h-12 w-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-black">3</div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Review, adjust, and audit</h3>
                                <p class="text-slate-600 mt-1">Check activity logs and use adjustments whenever physical counts need correction.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reveal">
                    <div class="glass rounded-[2rem] p-8 border border-white/70">
                        <h3 class="text-2xl font-black text-slate-900">Why this structure works</h3>
                        <div class="mt-6 grid sm:grid-cols-2 gap-4">
                            <div class="rounded-2xl bg-slate-50 p-5 border border-slate-100">
                                <div class="font-bold text-slate-900">Clear statuses</div>
                                <p class="mt-2 text-sm text-slate-600">Waiting, Ready, Done, and Canceled give teams a shared language.</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-5 border border-slate-100">
                                <div class="font-bold text-slate-900">Faster lookup</div>
                                <p class="mt-2 text-sm text-slate-600">Search and filters reduce time spent hunting for records.</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-5 border border-slate-100">
                                <div class="font-bold text-slate-900">Audit trail</div>
                                <p class="mt-2 text-sm text-slate-600">Logs and adjustments help explain how stock changed over time.</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-5 border border-slate-100">
                                <div class="font-bold text-slate-900">One dashboard</div>
                                <p class="mt-2 text-sm text-slate-600">Team members can jump between modules without leaving the app.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="modules" class="py-20 lg:py-28 bg-slate-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="reveal text-center max-w-3xl mx-auto">
                <p class="text-sm font-bold uppercase tracking-[0.24em] text-blue-600">Modules explained</p>
                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-950">The pages behind the workflow</h2>
                <p class="mt-4 text-lg text-slate-600">
                    These are the core areas users move through in the app. The landing page now explains each one clearly for first-time visitors.
                </p>
            </div>

            <div class="mt-12 grid md:grid-cols-2 xl:grid-cols-3 gap-6">
                <div class="info-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <h3 class="text-xl font-black text-slate-900">Dashboard</h3>
                    <p class="mt-3 text-slate-600">A snapshot of key metrics, quick filters, and shortcuts to high-priority actions.</p>
                </div>
                <div class="info-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <h3 class="text-xl font-black text-slate-900">Products</h3>
                    <p class="mt-3 text-slate-600">Manage item names, SKUs, categories, and units in a searchable catalog.</p>
                </div>
                <div class="info-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <h3 class="text-xl font-black text-slate-900">Receipts</h3>
                    <p class="mt-3 text-slate-600">Document incoming goods and keep a record of supplier deliveries.</p>
                </div>
                <div class="info-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <h3 class="text-xl font-black text-slate-900">Deliveries</h3>
                    <p class="mt-3 text-slate-600">Monitor outbound shipments, including customer details and status.</p>
                </div>
                <div class="info-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <h3 class="text-xl font-black text-slate-900">Transfers</h3>
                    <p class="mt-3 text-slate-600">Track stock movement across warehouses without losing context.</p>
                </div>
                <div class="info-card reveal rounded-3xl bg-white p-6 border border-slate-200/70 shadow-sm">
                    <h3 class="text-xl font-black text-slate-900">Activity Logs</h3>
                    <p class="mt-3 text-slate-600">Review system events and user actions to support accountability.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="benefits" class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <div class="reveal">
                    <p class="text-sm font-bold uppercase tracking-[0.24em] text-blue-600">Benefits</p>
                    <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-950">What teams get after moving to CoreInventory</h2>
                    <p class="mt-4 text-lg text-slate-600">
                        The goal is not just more pages. It is a cleaner operating rhythm, less manual rework, and faster decisions.
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="flex gap-4">
                            <div class="h-10 w-10 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center font-black">A</div>
                            <div>
                                <h3 class="font-bold text-slate-900">Fewer stock errors</h3>
                                <p class="text-slate-600">Better reconciliation means less mismatch between system records and physical counts.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="h-10 w-10 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center font-black">B</div>
                            <div>
                                <h3 class="font-bold text-slate-900">Faster daily work</h3>
                                <p class="text-slate-600">Users can move from one task to another without leaving the same interface.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="h-10 w-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-black">C</div>
                            <div>
                                <h3 class="font-bold text-slate-900">Better accountability</h3>
                                <p class="text-slate-600">Activity logs and statuses make it easier to explain who changed what and when.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reveal">
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div class="rounded-3xl bg-slate-900 text-white p-6 shadow-xl">
                            <div class="text-sm text-slate-300">Time saved</div>
                            <div class="mt-2 text-4xl font-black">Hours</div>
                            <p class="mt-3 text-slate-300 text-sm">Less manual checking and fewer spreadsheet merges.</p>
                        </div>
                        <div class="rounded-3xl bg-white p-6 border border-slate-200 shadow-sm">
                            <div class="text-sm text-slate-500">Accuracy</div>
                            <div class="mt-2 text-4xl font-black text-blue-600">Higher</div>
                            <p class="mt-3 text-slate-500 text-sm">Better control over receipts, transfers, and adjustments.</p>
                        </div>
                        <div class="rounded-3xl bg-white p-6 border border-slate-200 shadow-sm">
                            <div class="text-sm text-slate-500">Visibility</div>
                            <div class="mt-2 text-4xl font-black text-cyan-600">Clear</div>
                            <p class="mt-3 text-slate-500 text-sm">Everyone can see the current state of stock movement.</p>
                        </div>
                        <div class="rounded-3xl bg-emerald-50 p-6 border border-emerald-100 shadow-sm">
                            <div class="text-sm text-emerald-700">Confidence</div>
                            <div class="mt-2 text-4xl font-black text-emerald-600">Strong</div>
                            <p class="mt-3 text-emerald-700 text-sm">Teams trust the data when the workflow is consistent.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="py-20 lg:py-28 bg-slate-100">
        <div class="max-w-5xl mx-auto px-6">
            <div class="reveal text-center">
                <p class="text-sm font-bold uppercase tracking-[0.24em] text-blue-600">FAQ</p>
                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-950">Quick answers for new visitors</h2>
            </div>

            <div class="mt-12 space-y-4">
                <details class="reveal group rounded-2xl bg-white p-6 border border-slate-200 shadow-sm">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 font-bold text-slate-900">
                        What is CoreInventory used for?
                        <span class="text-blue-600 group-open:rotate-45 transition-transform">+</span>
                    </summary>
                    <p class="mt-4 text-slate-600">It is used to manage products and warehouse stock flow, including receipts, deliveries, transfers, and adjustments.</p>
                </details>
                <details class="reveal group rounded-2xl bg-white p-6 border border-slate-200 shadow-sm">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 font-bold text-slate-900">
                        Can one account manage multiple locations?
                        <span class="text-blue-600 group-open:rotate-45 transition-transform">+</span>
                    </summary>
                    <p class="mt-4 text-slate-600">Yes. The system is designed for multi-warehouse tracking and location-based stock movement.</p>
                </details>
                <details class="reveal group rounded-2xl bg-white p-6 border border-slate-200 shadow-sm">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 font-bold text-slate-900">
                        Where do I start?
                        <span class="text-blue-600 group-open:rotate-45 transition-transform">+</span>
                    </summary>
                    <p class="mt-4 text-slate-600">Create an account, sign in, then begin by setting up products and warehouses before recording stock actions.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6">
            <div class="reveal rounded-[2rem] bg-slate-900 text-white p-8 lg:p-12 relative overflow-hidden">
                <div class="absolute inset-0 opacity-30" style="background: radial-gradient(circle at top right, rgba(59,130,246,0.45), transparent 25%), radial-gradient(circle at bottom left, rgba(34,197,94,0.30), transparent 22%);"></div>
                <div class="relative grid lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.24em] text-cyan-300">Get started</p>
                        <h2 class="mt-4 text-3xl sm:text-4xl font-black">Ready to organize your warehouse data?</h2>
                        <p class="mt-4 text-slate-300 text-lg">
                            Sign in to explore the dashboard or create a new account if you are setting up the system for the first time.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4 lg:justify-end">
                        <?php if(isset($_SESSION['user_id'])) { ?>
                            <a href="dashboard.php" class="btn inline-flex justify-center rounded-2xl bg-white px-6 py-4 font-semibold text-slate-900 hover:bg-slate-100">Go to Dashboard</a>
                        <?php } else { ?>
                            <a href="login.php" class="btn inline-flex justify-center rounded-2xl bg-white px-6 py-4 font-semibold text-slate-900 hover:bg-slate-100">Login</a>
                            <a href="signup.php" class="btn inline-flex justify-center rounded-2xl border border-white/20 bg-white/10 px-6 py-4 font-semibold text-white hover:bg-white/15">Create Account</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="border-t border-slate-200 bg-white/80 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col sm:flex-row gap-4 items-center justify-between text-sm text-slate-500">
        <p>CoreInventory System &copy; (Developed By Yug Patel and Keval Sheth)<?php echo date("Y"); ?></p>
        <div class="flex gap-6 font-semibold">
            <a href="#features" class="hover:text-blue-600">Features</a>
            <a href="#workflow" class="hover:text-blue-600">How It Works</a>
            <a href="#faq" class="hover:text-blue-600">FAQ</a>
        </div>
    </div>
</footer>

<script>
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
</script>
</body>
</html>
