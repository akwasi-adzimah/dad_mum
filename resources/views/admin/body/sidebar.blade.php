 <div class="app-sidebar-menu">
                <div class="h-100" data-simplebar>

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">

                        <div class="logo-box">
                            <a href="{{ route('dashboard') }}" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{ asset('backend/assets/images/logo-pill-sm.svg') }}" alt="Dadmum Foundations logo" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('backend/assets/images/logo-pill-light.svg') }}" alt="Dadmum Foundations logo" height="24">
                                </span>
                            </a>
                            <a href="{{ route('dashboard') }}" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{ asset('backend/assets/images/logo-pill-sm.svg') }}" alt="Dadmum Foundations logo" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('backend/assets/images/logo-pill-dark.svg') }}" alt="Dadmum Foundations logo" height="24">
                                </span>
                            </a>
                        </div>

                        <ul id="side-menu">

                            <li class="menu-title">Menu</li>
                            <li>
                                <a href="{{ route('dashboard') }}" class="tp-link">
                                    <i data-feather="home"></i>
                                    <span> Dashboard </span>
                                </a>
                            </li>



                            <!-- <li>
                                <a href="landing.html" target="_blank">
                                    <i data-feather="globe"></i>
                                    <span> Landing </span>
                                </a>
                            </li> -->

                            <!--<li class="menu-title">Pages</li>-->

                            <li>
                                <a href="#patients" data-bs-toggle="collapse">
                                    <i data-feather="users"></i>
                                    <span> Patients </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="patients">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('add.patient') }}" class="tp-link">Add Patient</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('all.patients') }}" class="tp-link">View Patients</a>
                                        </li>


                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#drugs" data-bs-toggle="collapse">
                                    <i data-feather="box"></i>
                                    <span> Drugs </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="drugs">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('all.drugs') }}" class="tp-link">View Drugs</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('add.drug') }}" class="tp-link">Add Drug</a>
                                        </li>

                                    </ul>
                                </div>
                            </li>





                            <!--<li class="menu-title mt-2">General</li>-->

                            <li>
                                <a href="#purchases" data-bs-toggle="collapse">
                                    <i data-feather="box"></i>
                                    <span> Purchases </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="purchases">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('add.purchase') }}" class="tp-link">Add Purchase</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('all.purchases') }}" class="tp-link">View Purchases</a>
                                        </li>


                                    </ul>
                                </div>
                            </li>


                            <li>
                                <a href="#suppliers" data-bs-toggle="collapse">
                                    <i data-feather="cpu"></i>
                                    <span>Suppliers</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="suppliers">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('add.supplier') }}" class="tp-link">Add Supplier</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('all.suppliers') }}" class="tp-link">View Suppliers</a>
                                        </li>

                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#prescriptions" data-bs-toggle="collapse">
                                    <i data-feather="cpu"></i>
                                    <span>Prescriptions</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="prescriptions">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('add.prescription') }}" class="tp-link">Add Prescription</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('all.prescriptions') }}" class="tp-link">View Prescriptions</a>
                                        </li>

                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#reports" data-bs-toggle="collapse">
                                    <i data-feather="cpu"></i>
                                    <span>Reports</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="reports">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('all.report') }}" class="tp-link">All Reports</a>
                                        </li>
                                        <!--<li>
                                          <a href="{{ route('all.suppliers') }}" class="tp-link">View Suppliers</a>
                                        </li>-->

                                    </ul>
                                </div>
                            </li>














                        </ul>

                    </div>
                    <!-- End Sidebar -->

                    <div class="clearfix"></div>

                </div>
            </div>
