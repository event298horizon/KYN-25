

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-body">
                <div class="card card-info border-0">
                    <form id="loginModalForm" autocomplete="off"
                        class="login-form d-flex flex-column gap-4 rounded ">
                        @csrf

                        <div class="card-body p-4 secondaryText">
                            <div class="d-flex justify-content-between mb-2">
                                <h5 class="card-title mb-3 secondaryTitle1">
                                    <span class="primary_clr fw-600">Login</span> or <span
                                        class="primary_clr fw-600">Signup</span>
                                </h5>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <!-- Mobile Number Input -->
                            <div class="form-group row">
                                <label for="mobile" class="col-sm-12 col-form-label primaryText">Email</label>
                                <div class="col-sm-12">
                                    <input type="email" class="form-control shadow-none p-2 secondaryText" name="consumer_email"
                                        id="consumer_email" autocomplete="current-email" placeholder="Enter Your Email"
                                        required>
                                </div>
                            </div>
                            <div class="form-group row mb-2 passwordInput">
                                <label for="mobile" class="col-sm-12 col-form-label primaryText">Password</label>
                                <div class="col-sm-12 d-flex align-items-center position-relative ">
                                    <input type="password" class="form-control shadow-none p-2 secondaryText" name="consumer_password"
                                        id="consumer_password" autocomplete="current-password"
                                        placeholder="Enter Your Password" required>
                                    <span class="eyeButton position-absolute smallText" id="toggleSignInPassword"
                                        style="right: 20px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                        <i class="fa-solid fa-eye" id="pswdIcon"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="midLinks">
                                By continuing, I agree to the <a href="">Terms of Use</a> & <a href="">Privacy Policy</a>
                            </div>
                            <p id="loginError" class="text-danger smallText my-3 text-center d-none"></p>
                            <button type="submit" class="submitButton border-0 my-3 mx-auto primary_action_btn px-4 py-2 rounded">Sign
                                In</button>
                            <div class="midLinks">
                                Don't have an account? <span id="createUser" class="text-decoration-underline primary_clr cursor-pointer">Sign Up</span>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
{{-- SignUp Modal --}}
<div class="modal fade" id="signUpModal" tabindex="-1" aria-labelledby="signUpModalLabel">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-body">
                <div class="card card-info border-0">
                    <form id="signupModalForm" method="POST" autocomplete="off"
                        class="login-form d-flex flex-column gap-4 rounded ">
                        @csrf
                        <div class="card-body p-4 secondaryText">
                            <div class="d-flex justify-content-between mb-2">
                                <h5 class="card-title secondaryTitle1">  
                                    <span style="font-weight: bold;">Create an <span class="primary_clr">account</span> </span>
                                </h5>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="form-group row ">
                                <label for="consumer_name" class="col-sm-12 col-form-label primaryText">Name</label>
                                <div class="col-sm-12">
                                    <input type="text" class="form-control shadow-none secondaryText" name="consumer_name"
                                        id="consumer_name" placeholder="Enter Your Full Name" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="consumer_email" class="col-sm-12 col-form-label primaryText">Email</label>
                                <div class="col-sm-12">
                                    <input type="email" class="form-control shadow-none secondaryText"
                                        autocomplete="current-email" name="consumer_email" id="consumer_email"
                                        placeholder="Enter Your Email" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="consumer_phone_no" class="col-sm-12 col-form-label primaryText">Mobile Number</label>
                                <div class="col-sm-12">
                                    <input type="number" class="form-control shadow-none secondaryText" name="consumer_phone_no"
                                        id="consumer_phone_no" placeholder="Enter Your Mobile Number"
                                        oninput="this.value = this.value.slice(0,10)" required>
                                </div>
                            </div>
                            <div class="form-group row mb-2 ">
                                <label for="consumer_password" class="col-sm-12 col-form-label">Password</label>
                                <div class="col-sm-12">
                                    <input type="password" class="form-control shadow-none secondaryText"
                                        autocomplete="current-password" name="consumer_password" id="consumer_password"
                                        placeholder="Enter Your Password" required>
                                </div>
                            </div>
                            <div class="midLinks">
                                By continuing, I agree to the <a href="">Terms of
                                    Use</a> & <a href="">Privacy
                                    Policy</a>
                            </div>
                            <p id="signupError" class="text-danger smallText my-3 text-center d-none"></p>
                            <button type="submit" class="submitButton border-0 my-3 mx-auto primary_action_btn px-4 py-2 rounded">Continue</button>
                            <div class="midLinks ">
                                Already have an account? <span id="loginUser" class="text-decoration-underline primary_clr cursor-pointer">Login</span>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>