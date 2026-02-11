@extends('layouts.app')
@section('content')
<div style="height:60px; width:100%; background: #000; "></div>

<section class="blog-detail-section">
    <div class="container-fluid blog-detail-container">

        <!-- BACK + TITLE -->
        <div class="blog-header">
            <a href="{{ route('blog') }}" class="back-link">←</a>

            <h1 class="blog-title">
                Why No-Code Platforms Are the Future of Web Development
            </h1>
        </div>

        <!-- IMAGE -->
        <div class="blog-image-wrap">
            <img src="{{ asset('images/blog1.png') }}" alt="Blog Image">
        </div>

        <!-- META -->
        <div class="blog-meta">
            <span class="text-white"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 17.5C14.1421 17.5 17.5 14.1421 17.5 10C17.5 5.85786 14.1421 2.5 10 2.5C5.85786 2.5 2.5 5.85786 2.5 10C2.5 14.1421 5.85786 17.5 10 17.5Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M10 5.83301V8.96967C10 9.27925 10.0862 9.58271 10.249 9.84603C10.4118 10.1094 10.6447 10.3221 10.9217 10.4605L13.3333 11.6663" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                | 04 Dec 2025</span>
        </div>

        <!-- CONTENT -->
        <div class="blog-content">

            <p>
                Retirement planning is essential for ensuring financial security and peace of mind in your golden years. In this blog post, we discuss key retirement planning strategies, including setting retirement goals, estimating retirement expenses, maximizing retirement savings accounts, and creating a sustainable withdrawal plan. Whether you're decades away from retirement or nearing your retirement age, this guide will help you take proactive steps towards a financially secure future.
            </p>

            <h2>
                From setting clear retirement goals to estimating your future expenses and income needs
            </h2>

            <p>
                we'll guide you through the process of creating a solid retirement plan tailored to your unique circumstances. Whether you're decades away from retirement or nearing your retirement age, this guide offers valuable insights to help you make informed decisions and take proactive steps towards achieving your retirement objectives.
            </p>

            <h2>
                Planning for retirement doesn't end with accumulating savings
            </h2>

            <p>
                It also involves developing a sustainable withdrawal strategy to ensure your funds last throughout your retirement years. We'll discuss key factors to consider when creating a withdrawal plan, such as your expected lifespan, inflation, and investment returns, to help you strike the right balance between enjoying your retirement lifestyle and preserving your financial security.
            </p>

            <h2>Planning before starting</h2>

            <p>
                Whether you're just starting your career, mid-career, or approaching retirement age, it's never too early or too late to begin planning for your future. Join us as we empower you with the knowledge and tools you need to take control of your retirement destiny and embark on the path towards a financially secure and fulfilling retirement.
            </p>

            <h2>From setting clear retirement goals to estimating your future expenses and income needs</h2>

            <p>we'll guide you through the process of creating a solid retirement plan tailored to your unique circumstances. Whether you're decades away from retirement or nearing your retirement age, this guide offers valuable insights to help you make informed decisions and take proactive steps towards achieving your retirement objectives.</p>

        </div>

        <!-- SHARE -->
        <div class="blog-share">
            <span>Share On:</span>
            <a href="#" class="share-btn fb"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 12C22 6.48 17.52 2 12 2C6.48 2 2 6.48 2 12C2 16.84 5.44 20.87 10 21.8V15H8V12H10V9.5C10 7.57 11.57 6 13.5 6H16V9H14C13.45 9 13 9.45 13 10V12H16V15H13V21.95C18.05 21.45 22 17.19 22 12Z" fill="white" />
                </svg>
            </a>
            <a href="#" class="share-btn insta"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 3C17.3261 3 18.5979 3.52678 19.5355 4.46447C20.4732 5.40215 21 6.67392 21 8V16C21 17.3261 20.4732 18.5979 19.5355 19.5355C18.5979 20.4732 17.3261 21 16 21H8C6.67392 21 5.40215 20.4732 4.46447 19.5355C3.52678 18.5979 3 17.3261 3 16V8C3 6.67392 3.52678 5.40215 4.46447 4.46447C5.40215 3.52678 6.67392 3 8 3H16ZM12 8C10.9391 8 9.92172 8.42143 9.17157 9.17157C8.42143 9.92172 8 10.9391 8 12C8 13.0609 8.42143 14.0783 9.17157 14.8284C9.92172 15.5786 10.9391 16 12 16C13.0609 16 14.0783 15.5786 14.8284 14.8284C15.5786 14.0783 16 13.0609 16 12C16 10.9391 15.5786 9.92172 14.8284 9.17157C14.0783 8.42143 13.0609 8 12 8ZM12 10C12.5304 10 13.0391 10.2107 13.4142 10.5858C13.7893 10.9609 14 11.4696 14 12C14 12.5304 13.7893 13.0391 13.4142 13.4142C13.0391 13.7893 12.5304 14 12 14C11.4696 14 10.9609 13.7893 10.5858 13.4142C10.2107 13.0391 10 12.5304 10 12C10 11.4696 10.2107 10.9609 10.5858 10.5858C10.9609 10.2107 11.4696 10 12 10ZM16.5 6.5C16.2348 6.5 15.9804 6.60536 15.7929 6.79289C15.6054 6.98043 15.5 7.23478 15.5 7.5C15.5 7.76522 15.6054 8.01957 15.7929 8.20711C15.9804 8.39464 16.2348 8.5 16.5 8.5C16.7652 8.5 17.0196 8.39464 17.2071 8.20711C17.3946 8.01957 17.5 7.76522 17.5 7.5C17.5 7.23478 17.3946 6.98043 17.2071 6.79289C17.0196 6.60536 16.7652 6.5 16.5 6.5Z" fill="white" />
                </svg>
            </a>
            <a href="#" class="share-btn linkedin"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19.707 3.00001H4.34703C4.1753 2.99922 4.00512 3.03246 3.84631 3.09781C3.6875 3.16316 3.54321 3.25933 3.42178 3.38076C3.30035 3.50219 3.20418 3.64648 3.13882 3.80529C3.07347 3.9641 3.04024 4.13429 3.04103 4.30601V19.694C3.04103 20.39 3.62103 21 4.34703 21H19.647C19.8188 21.0009 19.9891 20.9678 20.1481 20.9025C20.307 20.8372 20.4514 20.7411 20.5729 20.6196C20.6945 20.4982 20.7907 20.3538 20.8561 20.195C20.9216 20.0361 20.9548 19.8658 20.954 19.694V4.27701C21.013 3.58101 20.432 3.00001 19.707 3.00001ZM8.35403 18.3H5.71303V9.73501H8.35503L8.35403 18.3ZM7.01903 8.54501C6.81668 8.54608 6.61612 8.50698 6.42898 8.43001C6.24183 8.35303 6.07182 8.23969 5.92878 8.09656C5.78574 7.95342 5.67251 7.78333 5.59565 7.59614C5.5188 7.40895 5.47984 7.20837 5.48103 7.00601C5.48103 6.16501 6.17703 5.46801 7.01903 5.46801C7.86103 5.46801 8.55903 6.16501 8.55903 7.00601C8.55903 7.84701 7.91903 8.54501 7.01903 8.54501ZM18.371 18.3H15.729V14.148C15.729 13.161 15.7 11.855 14.336 11.855C12.942 11.855 12.739 12.958 12.739 14.061V18.3H10.097V9.73501H12.681V10.925H12.71C13.087 10.229 13.93 9.53201 15.236 9.53201C17.936 9.53201 18.429 11.274 18.429 13.655V18.3H18.371Z" fill="white" />
                </svg>
            </a>
            <a href="#" class="share-btn x"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.46967 3C4.02885 3 2.85742 4.15313 2.85742 5.57143V18.4286C2.85742 19.8469 4.02885 21 5.46967 21H18.5309C19.9717 21 21.1431 19.8469 21.1431 18.4286V5.57143C21.1431 4.15313 19.9717 3 18.5309 3H5.46967ZM17.5962 6.375L13.3595 11.1402L18.3431 17.625H14.4411L11.388 13.6915L7.89007 17.625H5.9513L10.4819 12.5263L5.70232 6.375H9.70232L12.4656 9.97098L15.6574 6.375H17.5962ZM16.0533 16.4839L9.11865 7.4558H7.96354L14.9758 16.4839H16.0493H16.0533Z" fill="white" />
                </svg>
            </a>
        </div>

    </div>
</section>

<div style="height:60px; width:100%; background: #000; "></div>

@endsection