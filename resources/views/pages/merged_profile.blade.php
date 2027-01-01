@extends('layouts.app')
@section('title', 'Company & Profile Settings')

@section('content')
    @php
        $prefixFields = [
            'purchasePrefix' => 'Purchase Prefix',
            'vehiclePurchaseOrderPrefix' => 'Vehicle Purchase Order Prefix',
            'stockTransferPrefix' => 'Stock Transfer Prefix',
            'salesPrefix' => 'Sales Prefix',
            'leadPrefix' => 'Lead Prefix',
            'quotationPrefix' => 'Quotation Prefix',
            'orderPrefix' => 'Order Prefix',
            'bookingPrefix' => 'Booking Prefix',
            'invoicePrefix' => 'Sales Invoice Prefix',
            'docketPrefix' => 'Docket Prefix',
            'cashPaymentPrefix' => 'Cash Payment Prefix',
            'cashReceptPrefix' => 'Cash Recept Prefix',
            'bankPaymentPrefix' => 'Bank Payment Prefix',
            'bankReceptPrefix' => 'Bank Recept Prefix',
            'journalPrefix' => 'Journal Prefix',
            'vehicleSrPrefix' => 'Vehicle Sr. Prefix',
        ];
    @endphp

    <div class="page-wrapper company-settings-page">
        <div class="content">
            <div class="company-settings-hero">
                <div class="company-settings-hero-copy">
                    <span class="settings-eyebrow"><i class="ti ti-adjustments-horizontal me-1"></i> WORKSPACE SETTINGS</span>
                    <h2>Company & Profile Settings</h2>
                    <p>Manage your company details, business information and account security from one place.</p>
                </div>
                <div class="settings-hero-mark"><i class="ti ti-building-store"></i></div>
            </div>

            <div class="settings-layout">
                <aside class="settings-sidebar">

                    {{-- Company Logo --}}
                    <div class="settings-sidebar-logo">
                        <img src="{{ $usercompany->logoImages ? asset('company_logo/' . $usercompany->logoImages) : asset('company_logo/default.jpg') }}"
                            alt="Company Logo" onerror="this.src='{{ asset('company_logo/default.jpg') }}'">
                    </div>

                    <div class="settings-sidebar-heading">SETTINGS MENU</div>

                    {{-- Mobile Navigation --}}
                    <div class="settings-nav-mobile">

                        <button type="button" class="settings-nav-arrow settings-nav-prev" aria-label="Previous settings">
                            <i class="ti ti-chevron-left"></i>
                        </button>

                        <div class="settings-nav-scroll">

                            <a href="#branch-information" class="settings-nav-link active">
                                <span class="settings-nav-icon"><i class="ti ti-building"></i></span>
                                <span>Branch Information</span>
                                <i class="ti ti-chevron-right ms-auto"></i>
                            </a>

                            <a href="#company-information" class="settings-nav-link">
                                <span class="settings-nav-icon"><i class="ti ti-building-community"></i></span>
                                <span>Company Information</span>
                                <i class="ti ti-chevron-right ms-auto"></i>
                            </a>

                            <a href="#registration-details" class="settings-nav-link">
                                <span class="settings-nav-icon"><i class="ti ti-certificate"></i></span>
                                <span>Registration Details</span>
                                <i class="ti ti-chevron-right ms-auto"></i>
                            </a>

                            <a href="#licensing-details" class="settings-nav-link">
                                <span class="settings-nav-icon"><i class="ti ti-license"></i></span>
                                <span>Licensing Details</span>
                                <i class="ti ti-chevron-right ms-auto"></i>
                            </a>

                            <a href="#banking-details" class="settings-nav-link">
                                <span class="settings-nav-icon"><i class="ti ti-building-bank"></i></span>
                                <span>Payment Details</span>
                                <i class="ti ti-chevron-right ms-auto"></i>
                            </a>

                            <a href="#company-messages" class="settings-nav-link">
                                <span class="settings-nav-icon"><i class="ti ti-message-2"></i></span>
                                <span>Company Messages</span>
                                <i class="ti ti-chevron-right ms-auto"></i>
                            </a>

                            <a href="#document-prefixes" class="settings-nav-link">
                                <span class="settings-nav-icon"><i class="ti ti-hash"></i></span>
                                <span>Prefixes</span>
                                <i class="ti ti-chevron-right ms-auto"></i>
                            </a>

                            <a href="#security-settings" class="settings-nav-link">
                                <span class="settings-nav-icon"><i class="ti ti-shield-lock"></i></span>
                                <span>Security Settings</span>
                                <i class="ti ti-chevron-right ms-auto"></i>
                            </a>

                        </div>

                        <button type="button" class="settings-nav-arrow settings-nav-next" aria-label="Next settings">
                            <i class="ti ti-chevron-right"></i>
                        </button>

                    </div>

                    <div class="settings-sidebar-note">
                        <i class="ti ti-info-circle"></i>
                        <span>Your information is saved to its existing company records.</span>
                    </div>

                </aside>

                <main class="settings-main">
                    {{-- BRANCH INFORMATION: company table --}}
                    <section class="settings-section" id="branch-information">
                        <div class="settings-section-heading">
                            <div class="settings-section-icon"><i class="ti ti-building"></i></div>
                            <div>
                                <h4>Branch Information</h4>
                                <p>Basic information and location for your active branch.</p>
                            </div>
                            <span class="settings-record-tag">COMPANY RECORD</span>
                        </div>
                        <form id="profileCompanyForm" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">Company Name</label><input type="text"
                                        class="form-control" name="companyName" id="companyName"
                                        value="{{ $company->companyName }}"></div>
                                <div class="col-md-6"><label class="form-label">Country</label><select class="form-select"
                                        id="profileCountryId" name="countryId">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                {{ $country->id == $company->countryId ? 'selected' : '' }}>
                                                {{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    <div id="profileCountryIdError"></div>
                                </div>
                                <div class="col-md-6"><label class="form-label">State</label><select class="form-select"
                                        id="profileStateId" name="stateId">
                                        <option value="">Select State</option>
                                    </select>
                                    <div id="profileStateIdError"></div>
                                </div>
                                <div class="col-md-6"><label class="form-label">District</label><select
                                        class="form-select" id="profileCityId" name="cityId">
                                        <option value="">Select District</option>
                                    </select>
                                    <div id="profileCityIdError"></div>
                                </div>
                                <div class="col-md-8"><label class="form-label">Address</label>
                                    <textarea class="form-control" name="companyAddress" rows="3" placeholder="Enter address">{{ $company->companyAddress }}</textarea>
                                </div>
                                <div class="col-md-4"><label class="form-label">Pincode</label><input type="text"
                                        class="form-control" name="pincode" id="pincode"
                                        value="{{ $company->pincode }}">
                                    <div id="pincodeError"></div>
                                </div>
                            </div>
                            <div class="settings-form-footer"><span><i class="ti ti-database me-1"></i>Saved in
                                    Company</span><button type="submit" class="btn btn-primary"><i
                                        class="ti ti-device-floppy me-1"></i>Save Branch Information</button></div>
                        </form>
                    </section>

                    {{-- COMPANY INFORMATION: usercompany table --}}
                    <section class="settings-section" id="company-information">
                        <div class="settings-section-heading">
                            <div class="settings-section-icon"><i class="ti ti-building-community"></i></div>
                            <div>
                                <h4>Company Information</h4>
                                <p>Business profile, registered address and primary contact details.</p>
                            </div>
                            <span class="settings-record-tag">USERCOMPANY RECORD</span>
                        </div>
                        <form id="userCompanyForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $usercompany->id }}">
                            <div class="company-brand-panel">
                                <div class="company-logo-preview"><img id="previewImg"
                                        src="{{ $usercompany->logoImages ? asset('company_logo/' . $usercompany->logoImages) : asset('company_logo/default.jpg') }}"
                                        alt="Company logo"></div>
                                <div class="company-brand-copy">
                                    <h5>Company Logo</h5>
                                    <p>Upload a JPG or PNG image. Maximum file size is 2 MB.</p>
                                    <div class="d-flex gap-2 flex-wrap"><input type="file" id="imageInput"
                                            name="logoImages" accept="image/png, image/jpeg" hidden><button
                                            type="button" class="btn btn-outline-primary btn-sm" id="uploadBtn"><i
                                                class="ti ti-upload me-1"></i>Change Image</button><button type="button"
                                            class="btn btn-light btn-sm" id="removeImgBtn"><i
                                                class="ti ti-refresh me-1"></i>Preview Default</button></div>
                                </div>
                                <div class="company-type-fields">
                                    <div><label class="form-label">Nature of Business</label><select
                                            class="form-select select2" name="natureOfBusiness">
                                            <option value="">Choose your Business</option>
                                            <option value="Automobile"
                                                {{ $usercompany->natureOfBusiness == 'Automobile' ? 'selected' : '' }}>
                                                Automobile</option>
                                            <option value="Retail"
                                                {{ $usercompany->natureOfBusiness == 'Retail' ? 'selected' : '' }}>Retail
                                            </option>
                                            <option value="Wholesale"
                                                {{ $usercompany->natureOfBusiness == 'Wholesale' ? 'selected' : '' }}>
                                                Wholesale</option>
                                        </select></div>
                                    <div><label class="form-label">Tax System</label><select class="form-select select2"
                                            name="taxSystem">
                                            <option value="GST"
                                                {{ $usercompany->taxSystem == 'GST' ? 'selected' : '' }}>GST</option>
                                            <option value="VAT"
                                                {{ $usercompany->taxSystem == 'VAT' ? 'selected' : '' }}>VAT</option>
                                            <option value="None"
                                                {{ $usercompany->taxSystem == 'None' ? 'selected' : '' }}>None</option>
                                        </select></div>
                                </div>
                            </div>
                            <div class="settings-subheading"><span>Registered Address & Contact</span><small>Business
                                    contact information</small></div>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">Country</label><select
                                        class="form-select" id="companyCountryId" name="countryId">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                {{ $country->id == $usercompany->countryId ? 'selected' : '' }}>
                                                {{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    <div id="companyCountryIdError"></div>
                                </div>
                                <div class="col-md-6"><label class="form-label">State</label><select class="form-select"
                                        id="companyStateId" name="stateId">
                                        <option value="">Select State</option>
                                    </select>
                                    <div id="companyStateIdError"></div>
                                </div>
                                <div class="col-md-6"><label class="form-label">State Code</label><input type="text"
                                        class="form-control" id="companyStateCode" placeholder="State Code" readonly>
                                </div>
                                <div class="col-md-6"><label class="form-label">District</label><select
                                        class="form-select" id="companyCityId" name="cityId">
                                        <option value="">Select District</option>
                                    </select>
                                    <div id="companyCityIdError"></div>
                                </div>
                                <div class="col-md-6"><label class="form-label">Address Line 1</label><input
                                        type="text" class="form-control" name="address1"
                                        value="{{ $usercompany->address1 }}" placeholder="Enter Address Line 1"></div>
                                <div class="col-md-6"><label class="form-label">Address Line 2</label><input
                                        type="text" class="form-control" name="address2"
                                        value="{{ $usercompany->address2 }}" placeholder="Enter Address Line 2"></div>
                                <div class="col-md-4"><label class="form-label">City</label><input type="text"
                                        class="form-control" name="city" value="{{ $usercompany->city }}"
                                        placeholder="City"></div>
                                <div class="col-md-4"><label class="form-label">Pin Code</label><input type="text"
                                        class="form-control" name="pinCode" value="{{ $usercompany->pinCode }}"
                                        placeholder="Pin Code"></div>
                                <div class="col-md-4"><label class="form-label">Mobile</label><input type="text"
                                        class="form-control" name="mobileNo" value="{{ $usercompany->mobileNo }}"
                                        placeholder="Mobile Number"></div>
                                <div class="col-md-4"><label class="form-label">Phone</label><input type="text"
                                        class="form-control" name="phoneNo" value="{{ $usercompany->phoneNo }}"
                                        placeholder="Phone Number"></div>
                                <div class="col-md-4"><label class="form-label">Email</label><input type="email"
                                        class="form-control" name="email" value="{{ $usercompany->email }}"
                                        placeholder="Email Address"></div>
                                <div class="col-md-4"><label class="form-label">Website</label><input type="text"
                                        class="form-control" name="website" value="{{ $usercompany->website }}"
                                        placeholder="Website URL"></div>
                                <div class="col-md-4"><label class="form-label">Date Format</label><select
                                        class="form-select" name="dateFormat">
                                        <option value="Indian"
                                            {{ $usercompany->dateFormat == 'Indian' ? 'selected' : '' }}>Indian</option>
                                        <option value="US" {{ $usercompany->dateFormat == 'US' ? 'selected' : '' }}>US
                                        </option>
                                    </select></div>
                            </div>
                            <div class="settings-form-footer"><span><i class="ti ti-database me-1"></i>Saved in
                                    Usercompany</span><button type="submit" class="btn btn-primary"><i
                                        class="ti ti-device-floppy me-1"></i>Save Company Information</button></div>
                        </form>
                    </section>

                    <section class="settings-section" id="registration-details">
                        <div class="settings-section-heading">
                            <div class="settings-section-icon"><i class="ti ti-certificate"></i></div>
                            <div>
                                <h4>Registration Details</h4>
                                <p>Tax and statutory registration identifiers.</p>
                            </div>
                        </div>
                        <div class="settings-section-body">
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">GST No.</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="GSTNo"
                                        value="{{ $usercompany->GSTNo }}" placeholder="GST Number"></div>
                                <div class="col-md-6"><label class="form-label">VAT No.</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="VATNo"
                                        value="{{ $usercompany->VATNo }}" placeholder="VAT Number"></div>
                                <div class="col-md-6"><label class="form-label">PAN No. / PIN</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="panNoOrPin"
                                        value="{{ $usercompany->panNoOrPin }}" placeholder="PAN Number"></div>
                                <div class="col-md-6"><label class="form-label">TAN No.</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="TANNo"
                                        value="{{ $usercompany->TANNo }}" placeholder="TAN Number"></div>
                                <div class="col-md-6"><label class="form-label">CIN</label><input form="userCompanyForm"
                                        type="text" class="form-control" name="cin"
                                        value="{{ $usercompany->cin }}" placeholder="CIN"></div>
                            </div>
                        </div>
                    </section>

                    <section class="settings-section" id="licensing-details">
                        <div class="settings-section-heading">
                            <div class="settings-section-icon"><i class="ti ti-license"></i></div>
                            <div>
                                <h4>Licensing Details</h4>
                                <p>Dealer licensing and business coverage details.</p>
                            </div>
                        </div>
                        <div class="settings-section-body">
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">DL No. 1</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="DLNo1"
                                        value="{{ $usercompany->DLNo1 }}" placeholder="DL Number 1"></div>
                                <div class="col-md-6"><label class="form-label">DL No. 2</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="DLNo2"
                                        value="{{ $usercompany->DLNo2 }}" placeholder="DL Number 2"></div>
                                <div class="col-md-6"><label class="form-label">Deals In</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="dealsIn"
                                        value="{{ $usercompany->dealsIn }}" placeholder="Enter Products/Services"></div>
                                <div class="col-md-6"><label class="form-label">Dealer Code</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="dealerCode"
                                        value="{{ $usercompany->dealerCode }}" placeholder="Dealer Code"></div>
                                <div class="col-md-6"><label class="form-label">Dealer Location</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="dealerLocation"
                                        value="{{ $usercompany->dealerLocation }}" placeholder="Dealer Location"></div>
                            </div>
                        </div>
                    </section>

                    <section class="settings-section" id="banking-details">
                        <div class="settings-section-heading">
                            <div class="settings-section-icon"><i class="ti ti-building-bank"></i></div>
                            <div>
                                <h4>Payment Details</h4>
                                <p>Bank account information used by your company.</p>
                            </div>
                        </div>
                        <div class="settings-section-body">
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">Account Holder Name</label><input
                                        form="userCompanyForm" type="text" class="form-control"
                                        name="accountHolderName" id="accountHolderName"
                                        value="{{ $usercompany->accountHolderName }}" placeholder="Account Holder Name">
                                </div>
                                <div class="col-md-6"><label class="form-label">Bank Name</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="bankName"
                                        id="bankName" value="{{ $usercompany->bankName }}" placeholder="Bank Name">
                                </div>
                                <div class="col-md-6"><label class="form-label">Account Number</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="accountNumber"
                                        id="accountNumber" value="{{ $usercompany->accountNumber }}"
                                        placeholder="Account Number"></div>
                                <div class="col-md-6"><label class="form-label">IFSC Code</label><input
                                        form="userCompanyForm" type="text" class="form-control" name="ifscCode"
                                        id="ifscCode" value="{{ $usercompany->ifscCode }}" placeholder="IFSC Code">
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="settings-section" id="company-messages">
                        <div class="settings-section-heading">
                            <div class="settings-section-icon"><i class="ti ti-message-2"></i></div>
                            <div>
                                <h4>Company Messages</h4>
                                <p>Terms and messages used in your company documents.</p>
                            </div>
                        </div>
                        <div class="settings-section-body">
                            <div class="mb-3"><label class="form-label">Terms & Condition</label>
                                <textarea form="userCompanyForm" class="form-control summernote" name="termsCondition" id="termsCondition"
                                    rows="5">{{ $usercompany->termsCondition }}</textarea>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">Quotation Message</label>
                                    <textarea form="userCompanyForm" class="form-control summernote" name="quotationMessage" id="quotationMessage">{{ $usercompany->quotationMessage }}</textarea>
                                </div>
                                <div class="col-md-6"><label class="form-label">Docket Message</label>
                                    <textarea form="userCompanyForm" class="form-control summernote" name="docketMessage" id="docketMessage">{{ $usercompany->docketMessage }}</textarea>
                                </div>
                            </div>
                            <div class="settings-form-footer"><span><i class="ti ti-database me-1"></i>Saved in
                                    Usercompany</span><button type="submit" form="userCompanyForm"
                                    class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i>Save Company
                                    Details</button></div>
                        </div>
                    </section>

                    {{-- PREFIXES: company table --}}
                    <section class="settings-section" id="document-prefixes">
                        <div class="settings-section-heading">
                            <div class="settings-section-icon"><i class="ti ti-hash"></i></div>
                            <div>
                                <h4>Document Prefix Settings</h4>
                                <p>Set the prefixes used when generating business documents.</p>
                            </div><span class="settings-record-tag">COMPANY RECORD</span>
                        </div>
                        <div class="row g-3">
                            @foreach ($prefixFields as $field => $label)
                                <div class="col-xl-4 col-md-6"><label
                                        class="form-label">{{ $label }}</label><input form="profileCompanyForm"
                                        type="text" class="form-control" name="{{ $field }}"
                                        id="{{ $field }}" value="{{ $company->$field }}"></div>
                            @endforeach
                        </div>
                        <div class="settings-form-footer"><span><i class="ti ti-database me-1"></i>Saved in
                                Company</span><button type="submit" form="profileCompanyForm" class="btn btn-primary"><i
                                    class="ti ti-device-floppy me-1"></i>Save Prefix Settings</button></div>
                    </section>

                    <section class="settings-section" id="security-settings">
                        <div class="settings-section-heading">
                            <div class="settings-section-icon"><i class="ti ti-shield-lock"></i></div>
                            <div>
                                <h4>Security Settings</h4>
                                <p>Update the password used to access your account.</p>
                            </div>
                        </div>
                        <form id="changePasswordForm" method="POST" action="{{ route('profile.change-password') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-lg-4"><label class="form-label">Current Password</label>
                                    <div class="input-group"><input type="password" class="form-control"
                                            name="current_password" id="current_password"
                                            placeholder="Enter current password" autocomplete="current-password"><button
                                            class="btn btn-outline-secondary toggle-password-profile" type="button"
                                            data-target="#current_password"><i class="ti ti-eye"></i></button></div>
                                    <div id="current_password_error" class="text-danger small mt-1"></div>
                                </div>
                                <div class="col-lg-4"><label class="form-label">New Password</label>
                                    <div class="input-group"><input type="password" class="form-control"
                                            name="new_password" id="new_password" placeholder="Enter new password"
                                            autocomplete="new-password"><button
                                            class="btn btn-outline-secondary toggle-password-profile" type="button"
                                            data-target="#new_password"><i class="ti ti-eye"></i></button></div>
                                    <div class="password-strength mt-2">
                                        <div class="progress" style="height:5px">
                                            <div class="progress-bar" role="progressbar" style="width:0%"></div>
                                        </div><small class="text-muted" id="password-strength-text">Password
                                            strength</small>
                                    </div>
                                    <div id="new_password_error" class="text-danger small mt-1"></div>
                                </div>
                                <div class="col-lg-4"><label class="form-label">Confirm New Password</label>
                                    <div class="input-group"><input type="password" class="form-control"
                                            name="new_password_confirmation" id="new_password_confirmation"
                                            placeholder="Confirm new password" autocomplete="new-password"><button
                                            class="btn btn-outline-secondary toggle-password-profile" type="button"
                                            data-target="#new_password_confirmation"><i class="ti ti-eye"></i></button>
                                    </div>
                                    <div id="new_password_confirmation_error" class="text-danger small mt-1"></div>
                                </div>
                            </div>
                            <div class="settings-form-footer">
                                <div class="form-check"><input class="form-check-input" type="checkbox"
                                        id="showPasswordRules"><label class="form-check-label small"
                                        for="showPasswordRules">Show password requirements</label></div><button
                                    type="submit" class="btn btn-primary" id="changePasswordBtn"><i
                                        class="ti ti-key me-1"></i>Change Password</button>
                            </div>
                            <div class="password-requirements mt-3 p-3 rounded d-none" id="passwordRules">
                                <h6 class="mb-2 fw-semibold">Password must contain:</h6>
                                <div class="row g-2 small">
                                    <div class="col-sm-6 requirement length"><i
                                            class="ti ti-circle-x text-danger me-1"></i>At least 8 characters</div>
                                    <div class="col-sm-6 requirement uppercase"><i
                                            class="ti ti-circle-x text-danger me-1"></i>One uppercase letter</div>
                                    <div class="col-sm-6 requirement lowercase"><i
                                            class="ti ti-circle-x text-danger me-1"></i>One lowercase letter</div>
                                    <div class="col-sm-6 requirement number"><i
                                            class="ti ti-circle-x text-danger me-1"></i>One number</div>
                                    <div class="col-sm-6 requirement special"><i
                                            class="ti ti-circle-x text-danger me-1"></i>One special character</div>
                                </div>
                            </div>
                        </form>
                    </section>
                </main>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>
    <style>
        .company-settings-page {
            background: #f5f7fb;
            min-height: 100vh
        }

        .company-settings-page .content {
            padding-top: 24px;
            padding-bottom: 40px
        }

        .company-settings-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 34px;
            margin-bottom: 22px;
            border-radius: 16px;
            background: linear-gradient(120deg, #09265f 0%, #003399 58%, #1760c5 100%);
            color: #fff;
            box-shadow: 0 12px 28px rgba(0, 51, 153, .16)
        }

        .company-settings-hero:after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            right: 70px;
            top: -150px;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .035), 0 0 0 70px rgba(255, 255, 255, .025)
        }

        .settings-eyebrow {
            display: inline-flex;
            align-items: center;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #c9dcff;
            margin-bottom: 8px
        }

        .company-settings-hero h2 {
            color: #fff;
            font-size: 25px;
            font-weight: 700;
            margin: 0 0 6px
        }

        .company-settings-hero p {
            color: rgba(255, 255, 255, .76);
            margin: 0;
            font-size: 13px
        }

        .settings-hero-mark {
            position: relative;
            z-index: 1;
            width: 68px;
            height: 68px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 18px;
            background: rgba(255, 255, 255, .12);
            font-size: 32px;
            color: #fff
        }

        .settings-layout {
            display: grid;
            grid-template-columns: 245px minmax(0, 1fr);
            gap: 20px;
            align-items: start
        }

        .settings-sidebar {
            position: sticky;
            top: 18px;
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            padding: 16px 10px;
            box-shadow: 0 5px 20px rgba(24, 48, 90, .045)
        }

        .settings-sidebar-heading {
            padding: 4px 12px 12px;
            color: #8b96a8;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.1px
        }

        .settings-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 11px;
            margin: 2px 0;
            border-radius: 9px;
            color: #596579;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: all .2s ease
        }

        .settings-nav-link:hover {
            background: #f3f6fc;
            color: #003399
        }

        .settings-nav-link.active {
            background: #edf3ff;
            color: #003399
        }

        .settings-nav-link.active .settings-nav-icon {
            background: #003399;
            color: #fff
        }

        .settings-nav-icon {
            width: 29px;
            height: 29px;
            flex: 0 0 29px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: #f1f4f9;
            color: #64748b;
            font-size: 15px
        }

        .settings-sidebar-note {
            display: flex;
            gap: 8px;
            margin: 16px 5px 2px;
            padding: 11px;
            border-radius: 9px;
            background: #f6f8fc;
            color: #7b8798;
            font-size: 10px;
            line-height: 1.5
        }

        .settings-sidebar-note i {
            font-size: 15px;
            color: #003399
        }

        .settings-main {
            min-width: 0
        }

        .settings-section {
            scroll-margin-top: 18px;
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            margin-bottom: 17px;
            padding: 22px 24px;
            box-shadow: 0 5px 20px rgba(24, 48, 90, .04);
            transition: box-shadow .2s ease
        }

        .settings-section:hover {
            box-shadow: 0 8px 25px rgba(24, 48, 90, .065)
        }

        .settings-section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 17px;
            margin-bottom: 18px;
            border-bottom: 1px solid #edf0f5
        }

        .settings-section-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            flex: 0 0 42px;
            border-radius: 12px;
            background: #edf3ff;
            color: #003399;
            font-size: 20px
        }

        .settings-section-heading h4 {
            font-size: 15px;
            font-weight: 700;
            color: #25324a;
            margin: 0 0 3px
        }

        .settings-section-heading p {
            font-size: 11px;
            color: #8792a3;
            margin: 0
        }

        .settings-record-tag {
            margin-left: auto;
            padding: 5px 8px;
            border-radius: 5px;
            background: #f2f5fa;
            color: #758197;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .5px;
            white-space: nowrap
        }

        .settings-section .form-label {
            font-size: 11px;
            font-weight: 650;
            color: #4c586c;
            margin-bottom: 6px
        }

        .settings-section .form-control,
        .settings-section .form-select {
            min-height: 40px;
            border: 1px solid #dfe5ee;
            border-radius: 7px;
            color: #344054;
            font-size: 12px;
            box-shadow: none;
            padding: 9px 11px
        }

        .settings-section textarea.form-control {
            min-height: 88px
        }

        .settings-section .form-control:focus,
        .settings-section .form-select:focus {
            border-color: #7ea5ed;
            box-shadow: 0 0 0 3px rgba(0, 51, 153, .07)
        }

        .settings-form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #edf0f5
        }

        .settings-form-footer>span {
            font-size: 10px;
            color: #8994a5
        }

        .settings-form-footer .btn {
            font-size: 11px;
            font-weight: 600;
            border-radius: 7px;
            padding: 9px 14px;
            background: #003399;
            border-color: #003399
        }

        .settings-form-footer .btn:hover {
            background: #002b80;
            border-color: #002b80
        }

        .settings-subheading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 3px 0 15px;
            padding-bottom: 9px;
            border-bottom: 1px dashed #e5eaf1
        }

        .settings-subheading span {
            font-size: 12px;
            font-weight: 700;
            color: #344054
        }

        .settings-subheading small {
            font-size: 10px;
            color: #98a2b3
        }

        .company-brand-panel {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #e9eef6;
            border-radius: 11px;
            background: #fafbfd
        }

        .company-logo-preview {
            width: 70px;
            height: 70px;
            flex: 0 0 70px;
            padding: 5px;
            border: 1px solid #e3e8f0;
            border-radius: 10px;
            background: #fff
        }

        .company-logo-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain
        }

        .company-brand-copy {
            min-width: 150px;
            flex: 1
        }

        .company-brand-copy h5 {
            font-size: 12px;
            font-weight: 700;
            color: #344054;
            margin: 0 0 4px
        }

        .company-brand-copy p {
            font-size: 10px;
            color: #8a95a5;
            margin: 0 0 9px
        }

        .company-brand-copy .btn {
            font-size: 10px
        }

        .company-type-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            min-width: 260px
        }

        .company-type-fields .form-label {
            display: block
        }

        .company-type-fields .form-select {
            width: 100%
        }

        .password-requirements {
            background: #f6f8fc;
            border: 1px solid #e8edf5;
            color: #657187
        }

        .password-requirements .requirement {
            color: #687589
        }

        .note-editor {
            border-color: #dfe5ee !important;
            border-radius: 7px !important;
            overflow: hidden
        }

        .note-editor .note-toolbar {
            background: #f8fafd;
            border-color: #e8edf5
        }

        .note-editor .dropdown-menu {
            z-index: 999999 !important
        }

        .note-editable ul {
            list-style: disc !important;
            margin-left: 20px !important
        }

        .note-editable ol {
            list-style: decimal !important;
            margin-left: 20px !important
        }

        .settings-section .select2-container {
            width: 100% !important
        }

        .settings-section .select2-container--default .select2-selection--single {
            height: 40px;
            border: 1px solid #dfe5ee;
            border-radius: 7px
        }

        .settings-section .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
            padding-left: 11px;
            font-size: 12px;
            color: #344054
        }

        .settings-section .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
            right: 7px
        }

        .settings-section .invalid-feedback {
            font-size: 10px
        }

        .settings-section .is-invalid {
            border-color: #dc3545 !important
        }

        .settings-section .select2-selection.is-invalid {
            border-color: #dc3545 !important
        }

        @media(max-width:991px) {
            .settings-layout {
                grid-template-columns: 1fr
            }

            .settings-sidebar {
                position: relative;
                top: auto;
                display: flex;
                gap: 5px;
                overflow-x: auto;
                white-space: nowrap;
                padding: 9px
            }

            .settings-sidebar-heading,
            .settings-sidebar-note {
                display: none
            }

            .settings-nav-link {
                flex: 0 0 auto;
                margin: 0;
                padding: 8px
            }

            .settings-nav-link>span:nth-child(2) {
                font-size: 10px
            }

            .settings-nav-link>i {
                display: none !important
            }

            .settings-section {
                padding: 18px
            }
        }

        @media(max-width:575px) {
            .company-settings-hero {
                padding: 22px 18px;
                border-radius: 12px
            }

            .company-settings-hero h2 {
                font-size: 19px
            }

            .company-settings-hero p {
                font-size: 11px;
                max-width: 245px
            }

            .settings-hero-mark {
                width: 48px;
                height: 48px;
                font-size: 23px;
                border-radius: 13px
            }

            .settings-section {
                padding: 15px 13px
            }

            .settings-section-heading {
                gap: 9px
            }

            .settings-section-icon {
                width: 36px;
                height: 36px;
                flex-basis: 36px;
                font-size: 17px
            }

            .settings-section-heading h4 {
                font-size: 13px
            }

            .settings-section-heading p {
                font-size: 10px
            }

            .settings-record-tag {
                display: none
            }

            .company-brand-panel {
                align-items: flex-start;
                flex-wrap: wrap
            }

            .company-type-fields {
                width: 100%;
                min-width: 0
            }

            .settings-form-footer {
                align-items: flex-start;
                flex-direction: column
            }

            .settings-form-footer .btn {
                width: 100%
            }
        }

        /* Fixed workspace: keep the page still and scroll only the active form panel. */
        .company-settings-page {
            height: calc(100vh - 105px);
            min-height: 0 !important;
            overflow: hidden;
        }

        .company-settings-page>.content {
            height: 100%;
            min-height: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            padding-top: 16px;
            padding-bottom: 14px;
        }

        .company-settings-hero {
            flex: 0 0 auto;
            min-height: 104px;
            padding: 20px 28px;
            margin-bottom: 14px;
        }

        .settings-layout {
            flex: 1 1 auto;
            min-height: 0;
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 14px;
            align-items: stretch;
        }

        .settings-sidebar {
            position: static;
            height: fit-content;
            padding: 12px 9px;
            overflow: visible;
        }

        .settings-sidebar-heading {
            padding: 3px 10px 8px;
            font-size: 11px;
        }

        .settings-nav-link {
            min-height: 39px;
            gap: 9px;
            padding: 6px 9px;
            margin: 2px 0;
            font-size: 13px;
            line-height: 1.25;
        }

        .settings-nav-icon {
            width: 30px;
            height: 30px;
            flex-basis: 30px;
            font-size: 16px;
        }

        .settings-sidebar-note {
            margin-top: 10px;
            padding: 9px;
            font-size: 11px;
        }

        .settings-main {
            min-height: 0;
            height: 100%;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 3px;
            scrollbar-width: thin;
            scrollbar-color: #c8d3e3 transparent;
        }

        .settings-section {
            display: none;
            margin-bottom: 0;
            padding: 20px 22px;
        }

        .settings-section.active {
            display: block;
        }

        .settings-section-heading {
            padding-bottom: 14px;
            margin-bottom: 16px;
        }

        .settings-section-heading h4 {
            font-size: 17px;
        }

        .settings-section-heading p {
            font-size: 12px;
        }

        .settings-record-tag {
            font-size: 10px;
        }

        .settings-section .form-label {
            font-size: 13px;
            margin-bottom: 7px;
        }

        .settings-section .form-control,
        .settings-section .form-select {
            min-height: 42px;
            font-size: 14px;
            padding: 9px 12px;
        }

        .settings-section textarea.form-control {
            min-height: 96px;
        }

        .settings-form-footer>span {
            font-size: 12px;
        }

        .settings-form-footer .btn {
            font-size: 13px;
            padding: 10px 16px;
        }

        .settings-subheading span {
            font-size: 14px;
        }

        .settings-subheading small {
            font-size: 11px;
        }

        .company-brand-copy h5 {
            font-size: 14px;
        }

        .company-brand-copy p {
            font-size: 12px;
        }

        .company-brand-copy .btn {
            font-size: 12px;
        }

        .settings-section .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 14px;
        }

        .settings-section .invalid-feedback {
            font-size: 11px;
        }

        @media (max-width: 991px) {
            .company-settings-page {
                height: auto;
                min-height: calc(100vh - 105px) !important;
                overflow: visible;
            }

            .company-settings-page>.content {
                height: auto;
                overflow: visible;
            }

            .settings-layout {
                display: flex;
                flex-direction: column;
                min-height: 0;
            }

            .settings-sidebar {
                width: 100%;
                height: auto;
                flex: 0 0 auto;
            }

            .settings-main {
                width: 100%;
                height: auto;
                overflow: visible;
                padding-right: 0;
            }
        }

        @media (max-width: 575px) {
            .settings-nav-link {
                font-size: 12px;
            }

            .settings-section .form-label {
                font-size: 12px;
            }

            .settings-section .form-control,
            .settings-section .form-select {
                font-size: 13px;
            }
        }

        /* Settings Layout Spacing */
        .settings-layout {
            column-gap: 26px !important;
            grid-template-columns: 220px minmax(0, 1fr);
        }

        /* Settings Menu Heading */
        .settings-sidebar-heading {
            font-family: inherit !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            letter-spacing: 0.7px !important;
            color: #64748b !important;
        }

        /* Settings Navigation Typography */
        .settings-nav-link {
            font-family: inherit !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            letter-spacing: 0 !important;
            line-height: 1.4 !important;
            color: #475569;
        }

        .settings-nav-link.active {
            font-weight: 600 !important;
            color: #003399 !important;
        }

        .settings-nav-link:hover {
            color: #003399 !important;
        }

        /* Visible gap between Settings Menu and Main Content */
        @media (min-width: 992px) {
            .settings-layout {
                column-gap: 22px !important;
            }
        }

        /* Fix Settings Menu and Main Content Gap */
        @media (min-width: 992px) {
            .settings-layout {
                display: grid !important;
                grid-template-columns: 196px minmax(0, 1fr) !important;
                column-gap: 24px !important;
            }

            .settings-sidebar {
                min-width: 0;
                position: relative;
                z-index: 1;
            }

            .settings-main {
                min-width: 0;
                margin-left: 0 !important;
            }
        }

        /* Fix Sidebar and Main Content Overlap */
        @media (min-width: 992px) {
            .settings-layout {
                display: grid !important;
                grid-template-columns: 220px minmax(0, 1fr) !important;
                column-gap: 24px !important;
                align-items: start !important;
            }

            .settings-sidebar {
                width: 100% !important;
                min-width: 0 !important;
                box-sizing: border-box !important;
                margin: 0 !important;
            }

            .settings-main {
                width: 100% !important;
                min-width: 0 !important;
                box-sizing: border-box !important;
                margin: 0 !important;
            }
        }

        /* Align Settings Menu Top with Main Content */
        @media (min-width: 992px) {
            .settings-sidebar {
                margin-top: -13px !important;
            }
        }

        /* Company Logo in Settings Sidebar */
        .settings-sidebar-logo {
            width: 76px;
            height: 76px;
            margin: 5px auto 14px;
            padding: 5px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #dce7ff;
            box-shadow: 0 3px 12px rgba(0, 51, 153, 0.10);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .settings-sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        /* Mobile Responsive Fix */
        @media (max-width: 767px) {

            .company-settings-page {
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
                min-height: 100vh !important;
                overflow-x: hidden !important;
                overflow-y: visible !important;
            }

            .company-settings-page>.content {
                width: 100% !important;
                max-width: 100% !important;
                padding: 12px !important;
                height: auto !important;
                overflow: visible !important;
                box-sizing: border-box !important;
            }

            .company-settings-hero {
                width: 100% !important;
                padding: 18px 15px !important;
                margin-bottom: 12px !important;
                box-sizing: border-box !important;
            }

            .company-settings-hero h2 {
                font-size: 19px !important;
            }

            .settings-layout {
                display: flex !important;
                flex-direction: column !important;
                width: 100% !important;
                gap: 12px !important;
                min-width: 0 !important;
            }

            .settings-sidebar {
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
                display: flex !important;
                flex-direction: row !important;
                overflow-x: auto !important;
                overflow-y: hidden !important;
                white-space: nowrap !important;
                padding: 10px !important;
                box-sizing: border-box !important;
            }

            .settings-sidebar-logo,
            .settings-sidebar-heading,
            .settings-sidebar-note {
                display: none !important;
            }

            .settings-nav-link {
                flex: 0 0 auto !important;
                width: auto !important;
                min-width: max-content !important;
                margin: 0 4px !important;
                padding: 9px 12px !important;
                font-size: 12px !important;
            }

            .settings-nav-link>i {
                display: none !important;
            }

            .settings-main {
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
                overflow: visible !important;
                padding: 0 !important;
                min-width: 0 !important;
            }

            .settings-section {
                width: 100% !important;
                max-width: 100% !important;
                padding: 15px !important;
                box-sizing: border-box !important;
            }

            .settings-section .row {
                --bs-gutter-x: 12px;
            }

            .company-brand-panel {
                flex-wrap: wrap !important;
                min-width: 0 !important;
            }

            .company-type-fields {
                width: 100% !important;
                min-width: 0 !important;
            }
        }

        /* Mobile Settings Navigation */
        .settings-nav-mobile {
            display: contents;
        }

        .settings-nav-scroll {
            display: contents;
        }

        .settings-nav-arrow {
            display: none;
        }

        @media (max-width: 767px) {
            .settings-sidebar {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                gap: 5px !important;
                padding: 8px !important;
            }

            .settings-nav-mobile {
                display: flex !important;
                align-items: center;
                width: 100%;
                min-width: 0;
                gap: 5px;
            }

            .settings-nav-scroll {
                display: flex !important;
                flex: 1;
                min-width: 0;
                gap: 5px;
                overflow-x: auto;
                overflow-y: hidden;
                scroll-behavior: smooth;
                scrollbar-width: thin;
                scrollbar-color: #003399 #edf1f7;
                -webkit-overflow-scrolling: touch;
            }

            .settings-nav-scroll::-webkit-scrollbar {
                height: 3px;
            }

            .settings-nav-scroll::-webkit-scrollbar-thumb {
                background: #003399;
                border-radius: 10px;
            }

            .settings-nav-link {
                flex: 0 0 auto !important;
                min-width: max-content !important;
                margin: 0 !important;
                white-space: nowrap !important;
            }

            .settings-nav-arrow {
                display: flex !important;
                flex: 0 0 30px;
                width: 30px;
                height: 36px;
                align-items: center;
                justify-content: center;
                border: 1px solid #dce5f2;
                border-radius: 8px;
                background: #fff;
                color: #003399;
                font-size: 18px;
            }
        }

        /* Final Mobile Settings Navigation Fix */
        @media (max-width: 767px) {

            .settings-layout>.settings-sidebar {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                width: 100% !important;
                height: auto !important;
                min-height: 54px !important;
                padding: 8px !important;
                margin: 0 !important;
                background: #fff !important;
                overflow: hidden !important;
                visibility: visible !important;
            }

            .settings-sidebar .settings-nav-mobile {
                display: flex !important;
                align-items: center !important;
                width: 100% !important;
                min-width: 0 !important;
                gap: 6px !important;
                visibility: visible !important;
            }

            .settings-sidebar .settings-nav-scroll {
                display: flex !important;
                flex: 1 1 auto !important;
                width: 0 !important;
                min-width: 0 !important;
                overflow-x: auto !important;
                overflow-y: hidden !important;
                gap: 6px !important;
                scrollbar-width: thin !important;
                -webkit-overflow-scrolling: touch;
            }

            .settings-sidebar .settings-nav-link {
                display: flex !important;
                flex: 0 0 auto !important;
                align-items: center !important;
                width: auto !important;
                min-width: max-content !important;
                margin: 0 !important;
                padding: 8px 10px !important;
                white-space: nowrap !important;
            }

            .settings-sidebar .settings-nav-arrow {
                display: flex !important;
                flex: 0 0 30px !important;
                width: 30px !important;
                height: 36px !important;
                align-items: center !important;
                justify-content: center !important;
            }
        }
    </style>
    <script>
        $(function() {
            // Show one settings section at a time; navigation does not scroll the page.
            const settingsSections = $('.settings-main .settings-section');

            function activateSettingsSection(target) {
                const section = $(target);
                if (!section.length) return;
                settingsSections.removeClass('active').hide();
                section.addClass('active').show();
                $('.settings-nav-link').removeClass('active');
                $('.settings-nav-link[href="' + target + '"]').addClass('active');
                if (window.innerWidth <= 767) {
                    setTimeout(keepActiveTabVisible, 50);
                }
                $('.settings-main').scrollTop(0);
            }
            $('.settings-nav-link').on('click', function(event) {
                event.preventDefault();
                activateSettingsSection($(this).attr('href'));
            });

            // Mobile settings navigation arrows
            $('.settings-nav-next').on('click', function() {
                $('.settings-nav-scroll').animate({
                    scrollLeft: '+=180'
                }, 250);
            });

            $('.settings-nav-prev').on('click', function() {
                $('.settings-nav-scroll').animate({
                    scrollLeft: '-=180'
                }, 250);
            });

            // Keep the active tab visible
            function keepActiveTabVisible() {
                const activeTab = document.querySelector('.settings-nav-link.active');
                const navScroll = document.querySelector('.settings-nav-scroll');

                if (!activeTab || !navScroll) return;

                const targetLeft =
                    activeTab.offsetLeft -
                    (navScroll.clientWidth - activeTab.offsetWidth) / 2;

                navScroll.scrollTo({
                    left: targetLeft,
                    behavior: 'smooth'
                });
            }

            activateSettingsSection('#branch-information');
            const branchCompany = @json($company);
            const registeredCompany = @json($usercompany);
            const defaultLogo = "{{ asset('company_logo/default.jpg') }}";

            // // Section navigation: active state follows the visible section.
            // const settingsSections = $('.settings-section');
            // const settingsLinks = $('.settings-nav-link');
            // settingsLinks.on('click', function(e) {
            //     e.preventDefault();
            //     const target = $($(this).attr('href'));
            //     if (target.length) $('html, body').animate({
            //         scrollTop: target.offset().top - 18
            //     }, 350);
            // });
            // if ('IntersectionObserver' in window) {
            //     const observer = new IntersectionObserver(function(entries) {
            //         entries.forEach(function(entry) {
            //             if (entry.isIntersecting) {
            //                 settingsLinks.removeClass('active');
            //                 settingsLinks.filter('[href="#' + entry.target.id + '"]').addClass(
            //                     'active');
            //             }
            //         });
            //     }, {
            //         rootMargin: '-15% 0px -70% 0px'
            //     });
            //     settingsSections.each(function() {
            //         observer.observe(this);
            //     });
            // }

            function setupLocation(prefix, company) {
                const country = $('#' + prefix + 'CountryId');
                const state = $('#' + prefix + 'StateId');
                const city = $('#' + prefix + 'CityId');
                const stateCode = $('#' + prefix + 'StateCode');
                country.select2({
                    width: '100%'
                });
                state.select2({
                    width: '100%'
                });
                city.select2({
                    width: '100%'
                });

                function loadStates(countryId, selectedStateId) {
                    state.html('<option value="">Select State</option>').trigger('change.select2');
                    city.html('<option value="">Select District</option>').trigger('change.select2');
                    if (!countryId) return;
                    $.get("{{ url('/api/states') }}/" + countryId, function(states) {
                        let html = '<option value="">Select State</option>';
                        states.forEach(function(item) {
                            html +=
                                `<option value="${item.id}" data-code="${item.iso2 || ''}" ${selectedStateId == item.id ? 'selected' : ''}>${item.stateName}</option>`;
                        });
                        state.html(html).trigger('change.select2');
                        if (stateCode.length) stateCode.val(state.find(':selected').data('code') || '');
                    });
                }

                function loadCities(stateId, selectedCityId) {
                    city.html('<option value="">Select District</option>').trigger('change.select2');
                    if (!stateId) return;
                    $.get("{{ url('/api/cities') }}/" + stateId, function(cities) {
                        let html = '<option value="">Select District</option>';
                        cities.forEach(function(item) {
                            html +=
                                `<option value="${item.id}" ${selectedCityId == item.id ? 'selected' : ''}>${item.cityName}</option>`;
                        });
                        city.html(html).trigger('change.select2');
                    });
                }
                if (company && company.countryId) {
                    $.get("{{ url('/api/states') }}/" + company.countryId, function(states) {
                        let html = '<option value="">Select State</option>';
                        states.forEach(function(item) {
                            html +=
                                `<option value="${item.id}" data-code="${item.iso2 || ''}" ${company.stateId == item.id ? 'selected' : ''}>${item.stateName}</option>`;
                        });
                        state.html(html).trigger('change.select2');
                        if (stateCode.length) stateCode.val(state.find(':selected').data('code') || '');
                        if (company.stateId) loadCities(company.stateId, company.cityId);
                    });
                }
                country.on('change', function() {
                    loadStates($(this).val(), null);
                });
                state.on('change', function() {
                    if (stateCode.length) stateCode.val(state.find(':selected').data('code') || '');
                    loadCities($(this).val(), null);
                });
            }

            setupLocation('profile', branchCompany);
            setupLocation('company', registeredCompany);

            // Branch information update -> existing profile.update endpoint / Company table.
            $('#profileCompanyForm').validate({
                rules: {
                    companyName: {
                        required: true
                    },
                    companyAddress: {
                        required: true
                    },
                    countryId: {
                        required: true
                    },
                    stateId: {
                        required: true
                    },
                    cityId: {
                        required: true
                    },
                    pincode: {
                        required: true
                    }
                },
                messages: {
                    companyName: 'Enter Company Name',
                    companyAddress: 'Enter Company Address',
                    countryId: 'Select Country',
                    stateId: 'Select State',
                    cityId: 'Select District',
                    pincode: 'Enter Pincode'
                },
                errorElement: 'div',
                errorClass: 'invalid-feedback',
                errorPlacement: function(error, element) {
                    if (element.hasClass('select2-hidden-accessible')) error.insertAfter(element.next(
                        '.select2'));
                    else error.insertAfter(element);
                },
                highlight: function(element) {
                    if ($(element).hasClass('select2-hidden-accessible')) $(element).next('.select2')
                        .find('.select2-selection').addClass('is-invalid');
                    else $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    if ($(element).hasClass('select2-hidden-accessible')) $(element).next('.select2')
                        .find('.select2-selection').removeClass('is-invalid');
                    else $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    $.ajax({
                        url: "{{ route('profile.update') }}",
                        type: 'POST',
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            toastr.success(res.message ||
                                'Branch information updated successfully');
                        },
                        error: function(xhr) {
                            toastr.error(xhr.responseJSON?.message || 'Update failed');
                        }
                    });
                    return false;
                }
            });

            // Company details update -> existing update-company endpoint / Usercompany table.
            $('#userCompanyForm').validate({
                rules: {
                    companyName: {
                        required: true
                    },
                    natureOfBusiness: {
                        required: true
                    },
                    address1: {
                        required: true
                    },
                    address2: {
                        required: true
                    },
                    city: {
                        required: true
                    },
                    countryId: {
                        required: true
                    },
                    stateId: {
                        required: true
                    },
                    cityId: {
                        required: true
                    },
                    pinCode: {
                        required: true,
                        digits: true
                    },
                    mobileNo: {
                        required: true,
                        digits: true
                    },
                    phoneNo: {
                        digits: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    GSTNo: {
                        required: true
                    },
                    panNoOrPin: {
                        required: true
                    },
                    accountHolderName: {
                        required: true
                    },
                    bankName: {
                        required: true
                    },
                    accountNumber: {
                        required: true
                    },
                    ifscCode: {
                        required: true
                    },
                    termsCondition: {
                        required: true
                    }
                },
                messages: {
                    companyName: 'Enter Company Name',
                    natureOfBusiness: 'Select Nature of Business',
                    address1: 'Enter Company Address',
                    address2: 'Enter Company Address',
                    city: 'Enter City',
                    countryId: 'Select Country',
                    stateId: 'Select State',
                    cityId: 'Select District',
                    pinCode: {
                        required: 'Enter Pin Code',
                        digits: 'Only numbers allowed'
                    },
                    mobileNo: {
                        required: 'Enter Mobile Number',
                        digits: 'Only numbers allowed'
                    },
                    phoneNo: {
                        digits: 'Only numbers allowed'
                    },
                    email: {
                        required: 'Enter Email',
                        email: 'Enter valid email'
                    },
                    GSTNo: 'Enter GST No',
                    panNoOrPin: 'Enter PAN No',
                    accountHolderName: 'Enter Account Holder Name',
                    bankName: 'Enter Bank Name',
                    accountNumber: 'Enter Account Number',
                    ifscCode: 'Enter IFSC Code',
                    termsCondition: 'Enter Terms & Condition'
                },
                errorClass: 'invalid-feedback d-block',
                highlight: function(el) {
                    $(el).addClass('is-invalid');
                },
                unhighlight: function(el) {
                    $(el).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    if ($.fn.summernote) $('.summernote').each(function() {
                        $(this).val($(this).summernote('code'));
                    });
                    const formData = new FormData(form);
                    $.ajax({
                        url: "{{ route('update-company') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            toastr.success(res.message || 'Company updated successfully');
                        },
                        error: function(xhr) {
                            toastr.error(xhr.responseJSON?.message || 'Update failed');
                        }
                    });
                    return false;
                }
            });

            // Company logo preview and upload selection.
            $('#uploadBtn').on('click', function() {
                $('#imageInput').click();
            });
            $('#imageInput').on('change', function() {
                const file = this.files && this.files[0];
                if (!file) return;
                if (!['image/jpeg', 'image/png'].includes(file.type)) {
                    toastr.error('Only JPG and PNG files are allowed!');
                    $(this).val('');
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    toastr.error('File size must be less than 2MB!');
                    $(this).val('');
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(event) {
                    $('#previewImg').attr('src', event.target.result);
                };
                reader.readAsDataURL(file);
            });
            $('#removeImgBtn').on('click', function() {
                $('#previewImg').attr('src', defaultLogo);
                $('#imageInput').val('');
            });

            if ($.fn.summernote) {
                $('.summernote').summernote({
                    height: 180,
                    placeholder: 'Enter message…',
                    dialogsInBody: true,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['font', ['fontsize', 'color']],
                        ['para', ['ul', 'ol', 'paragraph']]
                    ]
                });
            }

            // Password controls and strength meter.
            function updatePasswordRequirements(password) {
                const checks = {
                    length: password.length >= 8,
                    uppercase: /[A-Z]/.test(password),
                    lowercase: /[a-z]/.test(password),
                    number: /\d/.test(password),
                    special: /[@$!%*?&]/.test(password)
                };
                let score = 0;
                $.each(checks, function(key, valid) {
                    const item = $('.requirement.' + key);
                    item.find('i').toggleClass('ti-circle-check text-success', valid).toggleClass(
                        'ti-circle-x text-danger', !valid);
                    if (valid) score++;
                });
                const widths = [0, 20, 40, 60, 80, 100];
                $('.password-strength .progress-bar').css('width', widths[score] + '%');
                $('#password-strength-text').text(score < 2 ? 'Weak password' : score < 4 ? 'Medium password' :
                    score === 4 ? 'Good password' : 'Strong password');
            }
            $('#new_password').on('input', function() {
                updatePasswordRequirements($(this).val());
            });
            $('#showPasswordRules').on('change', function() {
                $('#passwordRules').toggleClass('d-none', !this.checked);
            });
            $(document).on('click', '.toggle-password-profile', function() {
                const input = $($(this).data('target'));
                const icon = $(this).find('i');
                const show = input.attr('type') === 'password';
                input.attr('type', show ? 'text' : 'password');
                icon.toggleClass('ti-eye', !show).toggleClass('ti-eye-off', show);
                input.trigger('focus');
            });
            $.validator.addMethod('strongPassword', function(value, element) {
                return this.optional(element) ||
                    /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
            });
            $.validator.addMethod('notEqualToCurrent', function(value) {
                return value !== $('#current_password').val();
            }, 'New password must be different from current password');
            $('#changePasswordForm').validate({
                rules: {
                    current_password: {
                        required: true,
                        minlength: 6
                    },
                    new_password: {
                        required: true,
                        minlength: 8,
                        strongPassword: true,
                        notEqualToCurrent: true
                    },
                    new_password_confirmation: {
                        required: true,
                        equalTo: '#new_password'
                    }
                },
                messages: {
                    current_password: {
                        required: 'Current password is required',
                        minlength: 'Password must be at least 6 characters'
                    },
                    new_password: {
                        required: 'New password is required',
                        minlength: 'Password must be at least 8 characters',
                        strongPassword: 'Password must contain uppercase, lowercase, number and special character',
                        notEqualToCurrent: 'New password cannot be same as current password'
                    },
                    new_password_confirmation: {
                        required: 'Please confirm your new password',
                        equalTo: 'Passwords do not match'
                    }
                },
                errorElement: 'div',
                errorClass: 'invalid-feedback',
                errorPlacement: function(error, element) {
                    const errorBox = $('#' + element.attr('id') + '_error');
                    if (errorBox.length) errorBox.html(error);
                    else error.insertAfter(element.closest('.input-group'));
                },
                highlight: function(el) {
                    $(el).addClass('is-invalid');
                },
                unhighlight: function(el) {
                    $(el).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    const button = $('#changePasswordBtn');
                    const original = button.html();
                    button.prop('disabled', true).html('<i class="ti ti-loader me-1"></i>Changing...');
                    $.ajax({
                        url: $(form).attr('action'),
                        type: 'POST',
                        data: $(form).serialize(),
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                form.reset();
                                $('.password-strength .progress-bar').css('width', '0%');
                                $('#password-strength-text').text('Password strength');
                                $('#passwordRules').addClass('d-none');
                                $('#showPasswordRules').prop('checked', false);
                                updatePasswordRequirements('');
                            } else toastr.error(response.message ||
                                'Failed to change password');
                        },
                        error: function(xhr) {
                            const errors = xhr.responseJSON?.errors || {};
                            $.each(errors, function(key, messages) {
                                $('#' + key + '_error').text(messages[0]);
                                $('#' + key).addClass('is-invalid');
                            });
                            toastr.error(xhr.responseJSON?.message ||
                                'Please fix the errors');
                        },
                        complete: function() {
                            button.prop('disabled', false).html(original);
                        }
                    });
                    return false;
                }
            });
        });
    </script>
@endpush
