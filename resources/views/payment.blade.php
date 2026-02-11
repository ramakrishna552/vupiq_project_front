@extends('layouts.user')

@section('content')

<div style="height: 80px; width: 100%; background:#000;"></div>

<section class="faq-hero-wrapper">
    <div class="faq-hero-container d-flex align-items-start justify-content-between">

        <!-- LEFT CONTENT -->
        <div class="faq-content">
            <p class="faq-subtitle">
                PAYMENT LOG
            </p>

            <h1 class="faq-title text-white">
                View and track all your payment transactions in one place.
            </h1>

            <div class="faq-breadcrumb">
                <span>Home</span>
                <span class="mx-2">»</span>
                <span class="active">PAYMENT LOG</span>
            </div>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="faq-image">
            <img src="{{ asset('images/ai-hand.png') }}" alt="AI Hand">
        </div>

    </div>
</section>

<div style="height: 80px; width: 100%; background:#000;"></div>

<!-- payment log  -->
<section class="payment-log-section">
    <div class="payment-log-container">

        <!-- HEADER -->
        <div class="payment-log-header">
            <h2 class="payment-log-title">Payment Log</h2>

            <div class="payment-search">
                <svg width="18" height="18" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke="#fff" stroke-width="2" />
                    <line x1="16.65" y1="16.65" x2="22" y2="22"
                        stroke="#fff" stroke-width="2" />
                </svg>
                <input type="text" placeholder="Search by transactions">
            </div>
        </div>

        <!-- DESKTOP + TABLET TABLE -->
        <div class="payment-log-table-wrapper">
            <div class="payment-log-table">

                <div class="table-header-rowp">
                    <div>Gateway | Transaction</div>
                    <div>Initiated</div>
                    <div>Amount</div>
                    <div>Conversion</div>
                    <div>Status</div>
                    <div>Details</div>
                </div>

                <div class="table-body">
                    <div class="table-rowp">
                        <div class="table-cellp">
                            <div class="bold">Online</div>
                            <div class="muted">KLKYXTJ17LXX</div>
                        </div>
                        <div class="table-cellp">
                            <div class="bold">2025-12-26 01:39 AM</div>
                            <div class="muted">2 weeks ago</div>
                        </div>
                        <div class="table-cellp">
                            <div>$1.00 USD + $0.00 USD</div>
                            <div class="bold">$1.00 USD</div>
                        </div>
                        <div class="table-cellp">
                            <div>$1.00 USD = 83.43 INR</div>
                            <div class="bold">83.43 INR</div>
                        </div>
                        <div class="table-cellp">
                            <div class="status-approved">● Approved</div>
                            <div class="muted">2 weeks ago</div>
                        </div>
                        <div class="table-cellp details-cellp">
                            <svg width="68" height="52" viewBox="0 0 68 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g filter="url(#filter0_i_564_2682)">
                                    <rect width="68" height="52" rx="8" fill="#232323" />
                                    <path d="M48.7311 26.645C48.6066 26.4665 45.6381 22.229 41.5416 19.3325C39.4176 17.828 36.7386 17 33.9996 17C31.2606 17 28.5831 17.828 26.4546 19.3325C22.3581 22.229 19.3926 26.4665 19.2681 26.645C19.0935 26.8962 19 27.1948 19 27.5007C19 27.8067 19.0935 28.1053 19.2681 28.3565C19.3926 28.535 22.3581 32.7725 26.4546 35.669C28.5831 37.172 31.2621 38 33.9996 38C36.7371 38 39.4176 37.172 41.5416 35.6675C45.6381 32.771 48.6066 28.5335 48.7311 28.355C48.9052 28.1039 48.9986 27.8056 48.9986 27.5C48.9986 27.1944 48.9052 26.8961 48.7311 26.645ZM33.9996 32.75C31.0986 32.75 28.7496 30.395 28.7496 27.5C28.7496 24.599 31.0986 22.25 33.9996 22.25C36.8946 22.25 39.2496 24.599 39.2496 27.5C39.2496 30.395 36.8946 32.75 33.9996 32.75ZM36.9996 27.5C36.9996 29.153 35.6526 30.5 33.9996 30.5C33.4062 30.5 32.8262 30.3241 32.3328 29.9944C31.8395 29.6648 31.455 29.1962 31.2279 28.6481C31.0009 28.0999 30.9414 27.4967 31.0572 26.9147C31.173 26.3328 31.4587 25.7982 31.8782 25.3787C32.2978 24.9591 32.8323 24.6734 33.4143 24.5576C33.9962 24.4419 34.5994 24.5013 35.1476 24.7284C35.6958 24.9554 36.1643 25.3399 36.494 25.8333C36.8236 26.3266 36.9996 26.9067 36.9996 27.5Z" fill="white" />
                                </g>
                                <defs>
                                    <filter id="filter0_i_564_2682" x="0" y="0" width="68" height="52" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                        <feOffset />
                                        <feGaussianBlur stdDeviation="4" />
                                        <feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1" />
                                        <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 1 0 0 0 0 1 0 0 0 0.25 0" />
                                        <feBlend mode="normal" in2="shape" result="effect1_innerShadow_564_2682" />
                                    </filter>
                                </defs>
                            </svg>
                        </div>
                    </div>

                    <!-- Add more table rows here -->
                    <div class="table-rowp">
                        <div class="table-cellp">
                            <div class="bold">PayPal</div>
                            <div class="muted">PYPL98765ABC</div>
                        </div>
                        <div class="table-cellp">
                            <div class="bold">2025-12-25 10:15 PM</div>
                            <div class="muted">2 weeks ago</div>
                        </div>
                        <div class="table-cellp">
                            <div>$2.50 USD + $0.25 USD</div>
                            <div class="bold">$2.75 USD</div>
                        </div>
                        <div class="table-cellp">
                            <div>$1.00 USD = 83.43 INR</div>
                            <div class="bold">229.43 INR</div>
                        </div>
                        <div class="table-cellp">
                            <div class="status-pending">● Pending</div>
                            <div class="muted">1 week ago</div>
                        </div>
                        <div class="table-cellp details-cellp">
                            <svg width="68" height="52" viewBox="0 0 68 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g filter="url(#filter0_i_564_2682)">
                                    <rect width="68" height="52" rx="8" fill="#232323" />
                                    <path d="M48.7311 26.645C48.6066 26.4665 45.6381 22.229 41.5416 19.3325C39.4176 17.828 36.7386 17 33.9996 17C31.2606 17 28.5831 17.828 26.4546 19.3325C22.3581 22.229 19.3926 26.4665 19.2681 26.645C19.0935 26.8962 19 27.1948 19 27.5007C19 27.8067 19.0935 28.1053 19.2681 28.3565C19.3926 28.535 22.3581 32.7725 26.4546 35.669C28.5831 37.172 31.2621 38 33.9996 38C36.7371 38 39.4176 37.172 41.5416 35.6675C45.6381 32.771 48.6066 28.5335 48.7311 28.355C48.9052 28.1039 48.9986 27.8056 48.9986 27.5C48.9986 27.1944 48.9052 26.8961 48.7311 26.645ZM33.9996 32.75C31.0986 32.75 28.7496 30.395 28.7496 27.5C28.7496 24.599 31.0986 22.25 33.9996 22.25C36.8946 22.25 39.2496 24.599 39.2496 27.5C39.2496 30.395 36.8946 32.75 33.9996 32.75ZM36.9996 27.5C36.9996 29.153 35.6526 30.5 33.9996 30.5C33.4062 30.5 32.8262 30.3241 32.3328 29.9944C31.8395 29.6648 31.455 29.1962 31.2279 28.6481C31.0009 28.0999 30.9414 27.4967 31.0572 26.9147C31.173 26.3328 31.4587 25.7982 31.8782 25.3787C32.2978 24.9591 32.8323 24.6734 33.4143 24.5576C33.9962 24.4419 34.5994 24.5013 35.1476 24.7284C35.6958 24.9554 36.1643 25.3399 36.494 25.8333C36.8236 26.3266 36.9996 26.9067 36.9996 27.5Z" fill="white" />
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- MOBILE VIEW -->
        <div class="payment-log-mobile">
            <div class="payment-card">
                <!-- <div class="card-header">
                    <div class="card-header-left">
                        <div class="bold">Online</div>
                        <div class="muted">KLKYXTJ17LXX</div>
                    </div>
                </div> -->

                <div class="card-body">

                    <div class="info-rowp">
                        <span class="info-labelp">Gateway | Transaction</span>
                        <span class="info-value">
                            <div>Online</div>
                            <div class="muted">KLKYXTJ17LXX</div>
                        </span>
                    </div>

                    <div class="info-rowp">
                        <span class="info-labelp">Initiated</span>
                        <span class="info-value">
                            <div>2025-12-26 01:39 AM</div>
                            <div class="muted">2 weeks ago</div>
                        </span>
                    </div>
                    <div class="info-rowp">
                        <span class="info-labelp">Amount</span>
                        <span class="info-value">
                            <div>$1.00 USD + $0.00 USD</div>
                            <div class="bold">$1.00 USD</div>
                        </span>
                    </div>
                    <div class="info-rowp">
                        <span class="info-labelp">Conversion</span>
                        <span class="info-value">
                            <div>$1.00 USD = 83.43 INR</div>
                            <div class="bold">83.43 INR</div>
                        </span>
                    </div>
                    <div class="info-rowp">
                        <span class="info-labelp">Status Time</span>
                        <span class="info-value">
                            <div style="color:#22C55E">● Approved</div>
                            <div class="muted">2 weeks ago</div>
                        </span>
                    </div>
                    <div class="info-rowp">
                        <span class="info-labelp">Details</span>
                        <span class="info-value">

                            <svg width="56" height="40" viewBox="0 0 68 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g filter="url(#filter0_i_564_2682)">
                                    <rect width="68" height="52" rx="8" fill="#232323" />
                                    <path d="M48.7311 26.645C48.6066 26.4665 45.6381 22.229 41.5416 19.3325C39.4176 17.828 36.7386 17 33.9996 17C31.2606 17 28.5831 17.828 26.4546 19.3325C22.3581 22.229 19.3926 26.4665 19.2681 26.645C19.0935 26.8962 19 27.1948 19 27.5007C19 27.8067 19.0935 28.1053 19.2681 28.3565C19.3926 28.535 22.3581 32.7725 26.4546 35.669C28.5831 37.172 31.2621 38 33.9996 38C36.7371 38 39.4176 37.172 41.5416 35.6675C45.6381 32.771 48.6066 28.5335 48.7311 28.355C48.9052 28.1039 48.9986 27.8056 48.9986 27.5C48.9986 27.1944 48.9052 26.8961 48.7311 26.645ZM33.9996 32.75C31.0986 32.75 28.7496 30.395 28.7496 27.5C28.7496 24.599 31.0986 22.25 33.9996 22.25C36.8946 22.25 39.2496 24.599 39.2496 27.5C39.2496 30.395 36.8946 32.75 33.9996 32.75ZM36.9996 27.5C36.9996 29.153 35.6526 30.5 33.9996 30.5C33.4062 30.5 32.8262 30.3241 32.3328 29.9944C31.8395 29.6648 31.455 29.1962 31.2279 28.6481C31.0009 28.0999 30.9414 27.4967 31.0572 26.9147C31.173 26.3328 31.4587 25.7982 31.8782 25.3787C32.2978 24.9591 32.8323 24.6734 33.4143 24.5576C33.9962 24.4419 34.5994 24.5013 35.1476 24.7284C35.6958 24.9554 36.1643 25.3399 36.494 25.8333C36.8236 26.3266 36.9996 26.9067 36.9996 27.5Z" fill="white" />
                                </g>
                            </svg>

                        </span>
                    </div>


                </div>

                <!-- <div class="card-footer">
                    <div class="details-icon-mobile">
                        <svg width="56" height="40" viewBox="0 0 68 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g filter="url(#filter0_i_564_2682)">
                                <rect width="68" height="52" rx="8" fill="#232323"/>
                                <path d="M48.7311 26.645C48.6066 26.4665 45.6381 22.229 41.5416 19.3325C39.4176 17.828 36.7386 17 33.9996 17C31.2606 17 28.5831 17.828 26.4546 19.3325C22.3581 22.229 19.3926 26.4665 19.2681 26.645C19.0935 26.8962 19 27.1948 19 27.5007C19 27.8067 19.0935 28.1053 19.2681 28.3565C19.3926 28.535 22.3581 32.7725 26.4546 35.669C28.5831 37.172 31.2621 38 33.9996 38C36.7371 38 39.4176 37.172 41.5416 35.6675C45.6381 32.771 48.6066 28.5335 48.7311 28.355C48.9052 28.1039 48.9986 27.8056 48.9986 27.5C48.9986 27.1944 48.9052 26.8961 48.7311 26.645ZM33.9996 32.75C31.0986 32.75 28.7496 30.395 28.7496 27.5C28.7496 24.599 31.0986 22.25 33.9996 22.25C36.8946 22.25 39.2496 24.599 39.2496 27.5C39.2496 30.395 36.8946 32.75 33.9996 32.75ZM36.9996 27.5C36.9996 29.153 35.6526 30.5 33.9996 30.5C33.4062 30.5 32.8262 30.3241 32.3328 29.9944C31.8395 29.6648 31.455 29.1962 31.2279 28.6481C31.0009 28.0999 30.9414 27.4967 31.0572 26.9147C31.173 26.3328 31.4587 25.7982 31.8782 25.3787C32.2978 24.9591 32.8323 24.6734 33.4143 24.5576C33.9962 24.4419 34.5994 24.5013 35.1476 24.7284C35.6958 24.9554 36.1643 25.3399 36.494 25.8333C36.8236 26.3266 36.9996 26.9067 36.9996 27.5Z" fill="white"/>
                            </g>
                        </svg>
                        <span>View Details</span>
                    </div>
                </div> -->
            </div>
        </div>

    </div>
</section>

@endsection