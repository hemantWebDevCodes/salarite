@extends('layouts.employer')

@section('title', 'Employer Registration | Salarite')

@section('content')
    <div class="emp-page-heading">
        <div class="emp-heading-icon"><i class="bi bi-briefcase-fill"></i></div>
        <div>
            <h1>Employer Registration</h1>
            <p>Complete your registration to start posting jobs</p>
        </div>
    </div>

    <div class="emp-stepper-card" id="empSteps">
        <div class="emp-stepper">
            <div class="emp-step active" data-step="1">
                <span class="emp-step-circle">1</span><span class="emp-step-label">Provisional Information</span>
            </div>
            <span class="emp-step-line"></span>
            <div class="emp-step" data-step="2">
                <span class="emp-step-circle">2</span><span class="emp-step-label">GST / PAN Verification</span>
            </div>
            <span class="emp-step-line"></span>
            <div class="emp-step" data-step="3">
                <span class="emp-step-circle">3</span><span class="emp-step-label">Company Logo</span>
            </div>
        </div>
    </div>

    <form id="employerRegistrationUi" novalidate>
        {{-- STEP 1: Provisional Information --}}
        <section class="emp-form-card emp-step-panel active" data-panel="1">
            <div class="emp-card-heading">
                <span class="emp-section-icon"><i class="bi bi-buildings-fill"></i></span>
                <div>
                    <h2>Company Details</h2>
                    <p>Tell us about your organization</p>
                </div>
            </div>
            <div class="emp-form-grid">
                <div class="emp-field">
                    <label for="employerType">Employer Type <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-building"></i>
                        <select class="form-select" id="employerType" required>
                            <option selected>Private Limited Companies</option>
                            <option>Public Limited Company</option>
                            <option>Partnership</option>
                            <option>Proprietorship</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>
                <div class="emp-field">
                    <label for="website">Website</label>
                    <div class="emp-input"><i class="bi bi-globe"></i><input class="form-control" type="url"
                            id="website" placeholder="https://www.yourcompany.com"></div>
                </div>
                <div class="emp-field">
                    <label for="orgName">Organization Name <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-buildings"></i><input class="form-control" id="orgName"
                            required placeholder="Enter organization name"></div>
                </div>
                <div class="emp-field">
                    <label for="contactPerson">Contact Person <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-person"></i><input class="form-control" id="contactPerson"
                            required placeholder="Enter contact person name"></div>
                </div>
                <div class="emp-field">
                    <label for="contactNumber">Contact Number <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-telephone-fill"></i><input class="form-control"
                            id="contactNumber" required inputmode="tel" placeholder="+91 98765 43210"></div>
                </div>
                <div class="emp-field">
                    <label for="pincode">Pincode <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-geo-alt-fill"></i><input class="form-control" id="pincode"
                            required maxlength="6" inputmode="numeric" placeholder="Enter pincode"></div>
                </div>
                <div class="emp-field">
                    <label for="locality">Locality <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-house-fill"></i><input class="form-control" id="locality"
                            required placeholder="Enter locality"></div>
                </div>
                <div class="emp-field">
                    <label for="city">City <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-buildings"></i><select class="form-select" id="city"
                            required>
                            <option value="" selected disabled>Select city</option>
                            <option>Jaipur</option>
                            <option>Delhi</option>
                            <option>Mumbai</option>
                            <option>Bengaluru</option>
                        </select></div>
                </div>
                <div class="emp-field emp-full">
                    <label for="email">Email ID (Any) <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-envelope-fill"></i><input class="form-control" type="email"
                            id="email" required placeholder="you@company.com"></div>
                </div>
            </div>
            <div class="emp-form-actions">
                <button type="button" class="btn btn-primary w-100 emp-next">Save &amp; Continue <i
                        class="bi bi-arrow-right-circle-fill"></i></button>
            </div>
        </section>

        {{-- STEP 2: GST / PAN --}}
        <section class="emp-form-card emp-step-panel" data-panel="2">
            <div class="emp-card-heading">
                <span class="emp-section-icon"><i class="bi bi-patch-check-fill"></i></span>
                <div>
                    <h2>Registration Verification</h2>
                    <p>Verify your company registration details</p>
                </div>
            </div>
            <div class="emp-choice-row">
                <label class="emp-choice selected"><input type="radio" name="registrationType" value="gst"
                        checked><span class="emp-choice-icon"><i class="bi bi-receipt"></i></span><span><strong>I have
                            GST</strong><small>Verify using GST number</small></span></label>
                <label class="emp-choice"><input type="radio" name="registrationType" value="pan"><span
                        class="emp-choice-icon"><i class="bi bi-card-text"></i></span><span><strong>I have
                            PAN</strong><small>Upload PAN document</small></span></label>
            </div>
            <div class="emp-gst-panel">
                <div class="emp-field"><label>GST Number <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-receipt"></i><input class="form-control"
                            placeholder="Enter GST number"></div><button class="btn btn-outline-primary emp-verify"
                        type="button">Verify GST</button>
                </div>
                <div class="emp-field"><label>Legal Name</label>
                    <div class="emp-input"><i class="bi bi-building"></i><input class="form-control"
                            placeholder="Legal name will appear after verification"></div>
                </div>
                <div class="emp-field"><label>Trade Name</label>
                    <div class="emp-input"><i class="bi bi-shop"></i><input class="form-control"
                            placeholder="Enter trade name"></div>
                </div>
                <div class="emp-field"><label>Address Line 1</label>
                    <div class="emp-input"><i class="bi bi-geo-alt"></i><input class="form-control"
                            placeholder="Building, street, area"></div>
                </div>
                <div class="emp-field emp-full"><label>Address Line 2</label>
                    <div class="emp-input"><i class="bi bi-geo"></i><input class="form-control"
                            placeholder="Landmark, locality"></div>
                </div>
            </div>
            <div class="emp-pan-panel d-none">
                <div class="emp-field emp-full"><label>PAN Number <b>*</b></label>
                    <div class="emp-input"><i class="bi bi-card-text"></i><input class="form-control"
                            placeholder="Enter PAN number"></div>
                </div>
                <div class="emp-upload"><i class="bi bi-cloud-arrow-up-fill"></i><strong>Upload PAN
                        document</strong><span>PDF, JPG or PNG · Maximum 2 MB</span><input type="file"
                        accept=".pdf,.jpg,.jpeg,.png"></div>
            </div>
            <div class="emp-form-actions emp-actions-split"><button type="button"
                    class="btn btn-outline-primary emp-prev"><i class="bi bi-arrow-left"></i> Previous</button><button
                    type="button" class="btn btn-primary emp-next">Save &amp; Continue <i
                        class="bi bi-arrow-right-circle-fill"></i></button></div>
        </section>

        {{-- STEP 3: Company Logo --}}
        <section class="emp-form-card emp-step-panel" data-panel="3">
            <div class="emp-card-heading">
                <span class="emp-section-icon"><i class="bi bi-image-fill"></i></span>
                <div>
                    <h2>Company Branding</h2>
                    <p>Upload your company logo and finish setup</p>
                </div>
            </div>
            <div class="emp-upload emp-logo-upload">
                <i class="bi bi-cloud-arrow-up-fill"></i><strong>Upload company logo</strong><span>Choose an image · JPG or
                    PNG · Maximum 2 MB</span>
                <input type="file" id="companyLogo" accept="image/png,image/jpeg">
                <div id="empLogoPreview" class="d-none"></div>
            </div>
            <div class="emp-field emp-referral"><label>Have a referral code?</label>
                <div class="emp-input"><i class="bi bi-ticket-perforated"></i><input class="form-control"
                        placeholder="Enter referral code (optional)"></div>
            </div>
            <div class="emp-terms"><label><input type="checkbox" required> I agree to the <a href="#">Terms &amp;
                        Conditions</a> and <a href="#">Privacy Policy</a>.</label></div>
            <div class="emp-form-actions emp-actions-split"><button type="button"
                    class="btn btn-outline-primary emp-prev"><i class="bi bi-arrow-left"></i> Previous</button><button
                    type="submit" class="btn btn-primary">Complete Registration <i
                        class="bi bi-check-circle-fill"></i></button></div>
        </section>
    </form>
    <div class="emp-quick-tip"><span class="emp-tip-icon"><i class="bi bi-lightbulb-fill"></i></span>
        <div><strong>Quick tip</strong>
            <p>Complete your company profile to help candidates recognize and trust your organization.</p>
        </div><small><i class="bi bi-check-circle-fill"></i> Better visibility to candidates</small>
    </div>
@endsection

@push('styles')
    @vite('resources/css/employer/registration.css')
@endpush
@push('scripts')
    @vite('resources/js/employer/registration.js')
@endpush
