{{-- Sidebar for the admin Dashboard --}}


<div id="dashboard_sidebar" class="dashboard_sidebar">
    {{-- Logo Display in the Dashboard--}}
    <div class="dashboard_sidebar__logo">
        <img src={{asset('/logos/primary-logo.png')}} alt="logo">
        {{-- <h1>{{$company_name}}</h1> --}}
    </div>

    {{-- Dashboard Search : Maybe someday when I configure the logic--}}

    {{-- <div class="dashboard_sidebar__search">
        <input type="search" placeholder="Search...">

        <svg class="with-icon_icon__MHUeb" data-testid="geist-icon" fill="none" height="24"
            shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="1.5" viewBox="0 0 24 24" width="24"
            style="color:var(--geist-foreground);width:24px;height:24px">
            <path d="M11 17.25a6.25 6.25 0 110-12.5 6.25 6.25 0 010 12.5z" />
            <path d="M16 16l4.5 4.5" />
        </svg>
    </div> --}}

    {{-- Dashboard Links --}}

    <div class="dashboard_sidebar__links">

        <a href="{{ route('home.index') }}">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M2.25 6.75L9 1.5L15.75 6.75V15C15.75 15.3978 15.592 15.7794 15.3107 16.0607C15.0294 16.342 14.6478 16.5 14.25 16.5H3.75C3.35218 16.5 2.97064 16.342 2.68934 16.0607C2.40804 15.7794 2.25 15.3978 2.25 15V6.75Z"
                    stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M6.75 16.5V9H11.25V16.5" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <span>Home</span>
        </a>

        <button id="dropdown-nav-website">
         <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M9.75 1.5H4.5C4.10218 1.5 3.72064 1.65804 3.43934 1.93934C3.15804 2.22064 3 2.60218 3 3V15C3 15.3978 3.15804 15.7794 3.43934 16.0607C3.72064 16.342 4.10218 16.5 4.5 16.5H13.5C13.8978 16.5 14.2794 16.342 14.5607 16.0607C14.842 15.7794 15 15.3978 15 15V6.75L9.75 1.5Z"
                    stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9.75 1.5V6.75H15" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <span>Website</span>


            <svg id="dropdown-nav-website-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </button>

        <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-website">
            <a href="{{ route('pages.index') }}">
                <span>Pages</span>
            </a>

            <a href="{{ route('testimonials.index') }}">
                <span>Testimonial</span>
            </a>

            <a href="{{ route('brands.index') }}">
                <span>Brands & Sponsors</span>
            </a>

            <a id="dropdown-nav-Blogs">
                <span>Blogs</span>

                <svg id="dropdown-nav-Blogs-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </a>

            <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Blogs">
                <a href="{{ route('blogs.index') }}">
                    <span>Blog</span>
                </a>
                <a href="{{ route('blogs-categories.index') }}">
                    <span>Blog categories</span>
                </a>
            </div>
        </div>
        

        <a href="{{ route('payment.index') }}">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M9.75 1.5H4.5C4.10218 1.5 3.72064 1.65804 3.43934 1.93934C3.15804 2.22064 3 2.60218 3 3V15C3 15.3978 3.15804 15.7794 3.43934 16.0607C3.72064 16.342 4.10218 16.5 4.5 16.5H13.5C13.8978 16.5 14.2794 16.342 14.5607 16.0607C14.842 15.7794 15 15.3978 15 15V6.75L9.75 1.5Z"
                    stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9.75 1.5V6.75H15" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <span>Payment</span>
        </a>
        <button id="dropdown-nav-ecommerce">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_62_639)">
                    <path
                        d="M6.75 16.5C7.16421 16.5 7.5 16.1642 7.5 15.75C7.5 15.3358 7.16421 15 6.75 15C6.33579 15 6 15.3358 6 15.75C6 16.1642 6.33579 16.5 6.75 16.5Z"
                        stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M15 16.5C15.4142 16.5 15.75 16.1642 15.75 15.75C15.75 15.3358 15.4142 15 15 15C14.5858 15 14.25 15.3358 14.25 15.75C14.25 16.1642 14.5858 16.5 15 16.5Z"
                        stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M0.75 0.75H3.75L5.76 10.7925C5.82858 11.1378 6.01643 11.448 6.29066 11.6687C6.56489 11.8895 6.90802 12.0067 7.26 12H14.55C14.902 12.0067 15.2451 11.8895 15.5193 11.6687C15.7936 11.448 15.9814 11.1378 16.05 10.7925L17.25 4.5H4.5"
                        stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_62_639">
                        <rect width="18" height="18" fill="white" />
                    </clipPath>
                </defs>
            </svg>
            <span>E-commerce</span>

            <svg id="dropdown-nav-ecommerce-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </button>

        <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-ecommerce">
            <button id="dropdown-nav-products">        
                <span>Products</span>
                <svg id="dropdown-nav-products-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-products">
                <a href="{{ route('products.index') }}">
                    <span>Product Items</span>
                </a>

                <a href="{{ route('product-categories.index') }}">
                    <span>Product Categories</span>
                </a>
            </div>
            <button id="dropdown-nav-Services">        
            <span>Services</span>


                <svg id="dropdown-nav-Services-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Services">
                <a href="{{ route('services.index') }}">
                    <span>Services Items</span>
                </a>

                <a href="{{ route('service-categories.index') }}">
                    <span>Services Categories</span>
                </a>
            </div>

            <button id="dropdown-nav-projects">
          
                <span>projects</span>


                <svg id="dropdown-nav-projects-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-projects">
                <a href="{{ route('projects.index') }}">
                    <span>Projects Items</span>
                </a>

                <a href="{{ route('projects-categories.index') }}">
                    <span>Projects Categories</span>
                </a>
            </div>
            <a href="{{ route('Errorpage.underupdates') }}">
                <span>Discounts</span>
            </a>
            <a href="{{ route('Errorpage.underupdates') }}">
                <span>Invoices</span>
            </a>
        </div>
        <button id="dropdown-nav-Careers">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z"  stroke-width="2" stroke-opacity="0.75" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke-opacity="0.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                
                
            <span>Careers</span>

            <svg id="dropdown-nav-Careers-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </button>

        <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Careers">
            <a href="/admin/career">
                <span>Career</span>
            </a>
            <a href="/admin/career-categories">
                <span>career Categories</span>
            </a>
            <a href="/admin/jobapplication">
                <span>Job Application</span>
            </a>
            <a href="/admin/joboffer">
                <span>Job Offer</span>
            </a>
            <a href="/admin/job-categories">
                <span>Job Categories</span>
            </a>
        </div>

        <a href="{{ route('media.index') }}">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">;
                <path stroke-opacity="0.75"
                    d="M14.25 2.25H3.75C2.92157 2.25 2.25 2.92157 2.25 3.75V14.25C2.25 15.0784 2.92157 15.75 3.75 15.75H14.25C15.0784 15.75 15.75 15.0784 15.75 14.25V3.75C15.75 2.92157 15.0784 2.25 14.25 2.25Z"
                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path stroke-opacity="0.75"
                    d="M6.375 7.5C6.99632 7.5 7.5 6.99632 7.5 6.375C7.5 5.75368 6.99632 5.25 6.375 5.25C5.75368 5.25 5.25 5.75368 5.25 6.375C5.25 6.99632 5.75368 7.5 6.375 7.5Z"
                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path stroke-opacity="0.75" d="M15.75 11.25L12 7.5L3.75 15.75" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <span>Media</span>
        </a> 
 
        <button id="dropdown-nav-Users">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z"  stroke-width="2" stroke-opacity="0.75" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke-opacity="0.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                
                
            <span>User Management</span>

            <svg id="dropdown-nav-Users-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </button>  

            <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Users">
                <a href="{{ route('candidates.index') }}">
                    <span>Candidates</span>
                </a>

                <a href="{{ route('recruiters.index') }}">
                    <span>Recruiters</span>
                </a>
                <a href="{{ route('users.index') }}">
                    <span>Staff</span>
                </a>                
            </div>



            <button id="dropdown-nav-Jobs">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z"  stroke-width="2" stroke-opacity="0.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke-opacity="0.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    
                    
                <span>Jobs</span>

                <svg id="dropdown-nav-Jobs-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>  

                <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Jobs">
                    <a href="{{ route('missions.index') }}">
                        <span>Mission</span>
                    </a>

                </div>

                <button id="dropdown-nav-Match">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z"  stroke-width="2" stroke-opacity="0.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke-opacity="0.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    
                    
                <span>Match Management</span>

                <svg id="dropdown-nav-Match-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>  

                <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Match">
                    <a href="{{ route('matches.index') }}">
                        <span>Matches</span>
                    </a>

                    <a href="{{ route('likes.index') }}">
                        <span>Likes</span>
                    </a>
                </div>

                <button id="dropdown-nav-Message">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z"  stroke-width="2" stroke-opacity="0.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke-opacity="0.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    
                    
                <span>Chat Management</span>

                <svg id="dropdown-nav-Message-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>  

                <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Message">
                    <a href="{{ route('chatthreads.index') }}">
                        <span>Chat Messages</span>
                    </a>

                    <a  href="{{ route('subscription.show') }}">
                        <span>Subscription</span>
                    </a>
                </div>

           <button id="dropdown-nav-Settings">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_53_1199)">
                    <path
                        d="M9 11.25C10.2426 11.25 11.25 10.2426 11.25 9C11.25 7.75736 10.2426 6.75 9 6.75C7.75736 6.75 6.75 7.75736 6.75 9C6.75 10.2426 7.75736 11.25 9 11.25Z"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke-opacity="0.75" />
                    <path
                        d="M14.55 11.25C14.4502 11.4762 14.4204 11.7271 14.4645 11.9704C14.5086 12.2137 14.6246 12.4382 14.7975 12.615L14.8425 12.66C14.982 12.7993 15.0926 12.9647 15.1681 13.1468C15.2436 13.3289 15.2824 13.5241 15.2824 13.7213C15.2824 13.9184 15.2436 14.1136 15.1681 14.2957C15.0926 14.4778 14.982 14.6432 14.8425 14.7825C14.7032 14.922 14.5378 15.0326 14.3557 15.1081C14.1736 15.1836 13.9784 15.2224 13.7812 15.2224C13.5841 15.2224 13.3889 15.1836 13.2068 15.1081C13.0247 15.0326 12.8593 14.922 12.72 14.7825L12.675 14.7375C12.4982 14.5646 12.2737 14.4486 12.0304 14.4045C11.7871 14.3604 11.5362 14.3902 11.31 14.49C11.0882 14.5851 10.899 14.7429 10.7657 14.9442C10.6325 15.1454 10.561 15.3812 10.56 15.6225V15.75C10.56 16.1478 10.402 16.5294 10.1207 16.8107C9.83936 17.092 9.45782 17.25 9.06 17.25C8.66218 17.25 8.28064 17.092 7.99934 16.8107C7.71804 16.5294 7.56 16.1478 7.56 15.75V15.6825C7.55419 15.4343 7.47384 15.1935 7.32938 14.9915C7.18493 14.7896 6.98305 14.6357 6.75 14.55C6.52379 14.4502 6.27286 14.4204 6.02956 14.4645C5.78626 14.5086 5.56176 14.6246 5.385 14.7975L5.34 14.8425C5.20069 14.982 5.03526 15.0926 4.85316 15.1681C4.67106 15.2436 4.47587 15.2824 4.27875 15.2824C4.08163 15.2824 3.88644 15.2436 3.70434 15.1681C3.52224 15.0926 3.35681 14.982 3.2175 14.8425C3.07804 14.7032 2.9674 14.5378 2.89191 14.3557C2.81642 14.1736 2.77757 13.9784 2.77757 13.7812C2.77757 13.5841 2.81642 13.3889 2.89191 13.2068C2.9674 13.0247 3.07804 12.8593 3.2175 12.72L3.2625 12.675C3.4354 12.4982 3.55139 12.2737 3.5955 12.0304C3.63962 11.7871 3.60984 11.5362 3.51 11.31C3.41493 11.0882 3.25707 10.899 3.05585 10.7657C2.85463 10.6325 2.61884 10.561 2.3775 10.56H2.25C1.85218 10.56 1.47064 10.402 1.18934 10.1207C0.908035 9.83936 0.75 9.45782 0.75 9.06C0.75 8.66218 0.908035 8.28064 1.18934 7.99934C1.47064 7.71804 1.85218 7.56 2.25 7.56H2.3175C2.56575 7.55419 2.8065 7.47384 3.00847 7.32938C3.21045 7.18493 3.36429 6.98305 3.45 6.75C3.54984 6.52379 3.57962 6.27286 3.5355 6.02956C3.49139 5.78626 3.3754 5.56176 3.2025 5.385L3.1575 5.34C3.01804 5.20069 2.9074 5.03526 2.83191 4.85316C2.75642 4.67106 2.71757 4.47587 2.71757 4.27875C2.71757 4.08163 2.75642 3.88644 2.83191 3.70434C2.9074 3.52224 3.01804 3.35681 3.1575 3.2175C3.29681 3.07804 3.46224 2.9674 3.64434 2.89191C3.82644 2.81642 4.02163 2.77757 4.21875 2.77757C4.41587 2.77757 4.61106 2.81642 4.79316 2.89191C4.97526 2.9674 5.14069 3.07804 5.28 3.2175L5.325 3.2625C5.50176 3.4354 5.72626 3.55139 5.96956 3.5955C6.21285 3.63962 6.46379 3.60984 6.69 3.51H6.75C6.97183 3.41493 7.16101 3.25707 7.29427 3.05585C7.42753 2.85463 7.49904 2.61884 7.5 2.3775V2.25C7.5 1.85218 7.65804 1.47064 7.93934 1.18934C8.22064 0.908035 8.60218 0.75 9 0.75C9.39782 0.75 9.77936 0.908035 10.0607 1.18934C10.342 1.47064 10.5 1.85218 10.5 2.25V2.3175C10.501 2.55884 10.5725 2.79463 10.7057 2.99585C10.839 3.19707 11.0282 3.35493 11.25 3.45C11.4762 3.54984 11.7271 3.57962 11.9704 3.5355C12.2137 3.49139 12.4382 3.3754 12.615 3.2025L12.66 3.1575C12.7993 3.01804 12.9647 2.9074 13.1468 2.83191C13.3289 2.75642 13.5241 2.71757 13.7213 2.71757C13.9184 2.71757 14.1136 2.75642 14.2957 2.83191C14.4778 2.9074 14.6432 3.01804 14.7825 3.1575C14.922 3.29681 15.0326 3.46224 15.1081 3.64434C15.1836 3.82644 15.2224 4.02163 15.2224 4.21875C15.2224 4.41587 15.1836 4.61106 15.1081 4.79316C15.0326 4.97526 14.922 5.14069 14.7825 5.28L14.7375 5.325C14.5646 5.50176 14.4486 5.72626 14.4045 5.96956C14.3604 6.21285 14.3902 6.46379 14.49 6.69V6.75C14.5851 6.97183 14.7429 7.16101 14.9442 7.29427C15.1454 7.42753 15.3812 7.49904 15.6225 7.5H15.75C16.1478 7.5 16.5294 7.65804 16.8107 7.93934C17.092 8.22064 17.25 8.60218 17.25 9C17.25 9.39782 17.092 9.77936 16.8107 10.0607C16.5294 10.342 16.1478 10.5 15.75 10.5H15.6825C15.4412 10.501 15.2054 10.5725 15.0042 10.7057C14.8029 10.839 14.6451 11.0282 14.55 11.25Z"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke-opacity="0.75" />
                </g>
                <defs>
                    <clipPath id="clip0_53_1199">
                        <rect width="18" height="18" fill="white" />
                    </clipPath>
                </defs>
            </svg>
            <span>Settings</span>


            <svg id="dropdown-nav-Settings-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </button>

        <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Settings">
            <a href="{{ route('general_settings.index') }}">
                <span>General settings</span>
            </a>

            <a href="{{ route('projects.index') }}">
                <span>Navbar</span>
            </a>

            <a href="{{ route('pagesstyle.index') }}">
                <span>Pages style</span>
            </a>
            <a href="{{ route('companies.index') }}">
                <span>Companies</span>
            </a>
            <a href="{{ route('citys.index') }}">
                <span>Cities</span>
            </a>
            <a href="{{ route('genralskills.index') }}">
                <span>General Skills</span>
            </a>
            <a href="{{ route('industry.index') }}">
                <span>Industries</span>
            </a>
            <a href="{{ route('tags.index') }}">
                <span>Tags</span>
            </a>
        </div>                


        <button id="dropdown-nav-Support">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z"  stroke-width="2" stroke-opacity="0.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke-opacity="0.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    
                    
                <span>Support Chat</span>

                <svg id="dropdown-nav-Support-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>  

                <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Support">
                    <a href="{{ route('contact.index') }}">
                        <span>User Message Reports</span>
                    </a>

                    <a href="{{ route('userplanindex') }}">
                        <span>User Plans</span>
                    </a>
                </div>


        <button id="dropdown-nav-Advertising">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z"  stroke-width="2" stroke-opacity="0.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke-opacity="0.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    
                    
                <span>Advertising</span>

                <svg id="dropdown-nav-Advertising-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>  

                <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Advertising">
                    <a href="{{ route('Errorpage.underupdates') }}">
                        <span>Support</span>
                    </a>

                    <a href="{{ route('Errorpage.underupdates') }}">
                        <span>Website Popups</span>
                    </a>
                </div>


       
                <button id="dropdown-nav-Advanced">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z"  stroke-width="2" stroke-opacity="0.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke-opacity="0.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    
                    
                <span>Advanced Settings</span>

                <svg id="dropdown-nav-Advanced-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>  

                <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-Advanced">
                <a href="{{ route('Errorpage.underupdates') }}">
                    <span>Activity</span>
                </a>

                    <button id="dropdown-nav-generator">
                        <span>Generator</span>

                        <svg id="dropdown-nav-generator-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke-opacity="0.75" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div class="dashboard_sidebar__links-innerlink hide" id="dropdown-menu-nav-generator">
                        <a href="{{ route('shortcode_generator') }}">
                            <span>Shortcode Generator</span>
                        </a>
                        <a href="{{ route('shortcode_editor') }}">
                            <span>Shortcode Editor</span>
                        </a>
                    </div>

                    <a href="{{ route('Errorpage.underupdates') }}">
                        <span>Documentation</span>
                    </a>
                    <a href="{{ route('Errorpage.underupdates') }}">
                        <span>Leads Generator</span>
                    </a>
                </div> 

        </a>
    </div>
</div>

<button id="dashboard_menu_toggle" class="dashboard_sidebar__button">
    <x-menu-icon />
</button>


<br><br>
