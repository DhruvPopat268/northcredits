@extends('admin/layouts/admin-master')
@section('title',!empty($title) ? $title : '')
@section('content')
    <div class="content container-fluid">

        <div class="row">
            <div class="col-lg-9">
                <div class="d-grid gap-3 gap-lg-5">
                    <!-- Card -->
                    <div class="card">
                        <!-- Profile Cover -->
                        <div class="profile-cover">
                            <div class="profile-cover-img-wrapper">
                                <img id="profileCoverImg" class="profile-cover-img" src="{{getAsset('img/1920x400/img2.jpg')}}" alt="Image Description">
                            </div>
                        </div>
                        <!-- End Profile Cover -->
                        <label class="avatar avatar-xxl avatar-circle avatar-uploader profile-cover-avatar" for="editAvatarUploaderModal">
                            <img id="editAvatarImgModal" class="avatar-img" src="{{getAsset('img/160x160/img6.jpg')}}" alt="Image Description">
                        </label>


                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title h4">Basic information</h2>
                        </div>
                        <!-- Body -->
                        <div class="card-body">
                            <div class="row mb-4">
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">First Name</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['first_name']) ? $customer['first_name'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Last Name</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['last_name']) ? $customer['last_name'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Phone</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['phone']) ? $customer['phone'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Email</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['email']) ? $customer['email'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Birth Date</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['birth_date']) ? $customer['birth_date'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Gender</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['gender']) ? $customer['gender'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Marital Status</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['marital_status']) ? $customer['marital_status'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Employee Type</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['employee_type']) ? $customer['employee_type'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Company Name</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['company_name']) ? $customer['company_name'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Company Name</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['lu_company_name']) ? $customer['lu_company_name'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Salary Mode</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['lu_salary_mode']) ? $customer['lu_salary_mode'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Education</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['lu_education']) ? $customer['lu_education'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Profession</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['lu_profession']) ? $customer['lu_profession'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Monthly Income</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['monthly_income']) ? $customer['monthly_income'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Pin Code</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['pin_code']) ? $customer['pin_code'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Address Line 1</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['address_line_1']) ? $customer['address_line_1'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Address Line 2</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['address_line_2']) ? $customer['address_line_2'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">City</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['city']) ? $customer['city'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Pan Number</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['pan_number']) ? $customer['pan_number'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Addhar Number</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['addhar_number']) ? $customer['addhar_number'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Coins</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['coins']) ? $customer['coins'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->

                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title h4">Reference information</h2>
                        </div>
                        <!-- Body -->
                        <div class="card-body">
                            <div class="row mb-4">
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Father Name</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['father_name']) ? $customer['father_name'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Mother Name</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['mother_name']) ? $customer['mother_name'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Contact Reference</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['contact_reference']) ? $customer['contact_reference'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Family Name</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['family_name']) ? $customer['family_name'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Family Phone</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['family_phone']) ? $customer['family_phone'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Friend Name</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['friend_name']) ? $customer['friend_name'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Friend Phone</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['friend_phone']) ? $customer['friend_phone'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Referral Code</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['referral_code']) ? $customer['referral_code'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Total Referral</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['total_referral']) ? $customer['total_referral'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Referral By</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['referral_by']) ? $customer['referral_by'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->
                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-3  h4 text-primary-dark">Loan Id</h5>
                                    <div class="col-sm-9">
                                        <h5 class=" text-muted h4">{{ !empty($customer['loan_id']) ? $customer['loan_id'] : ''}}</h5>
                                    </div>
                                </div>
                                <!-- END: Row -->


                            </div>
                        </div>
                        <!-- End Body -->
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title h4">Status</h2>
                        </div>
                        <!-- Body -->
                        <div class="card-body">
                            <div class="row mb-4">

                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-6  h4 text-primary-dark">Is Verified Pan Number</h5>
                                    <div class="col-sm-6">
                                        <h5 class=" text-muted h4">
                                            <i class="fad {{ !empty($customer['is_verified_pan_number']) ? 'fa-check text-success' : 'fa-times text-danger'}}"></i>
                                        </h5>
                                    </div>
                                </div>
                                <!-- END: Row -->

                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-6  h4 text-primary-dark">Is Verified Addhar Number</h5>
                                    <div class="col-sm-6">
                                        <h5 class=" text-muted h4">
                                            <i class="fad {{ !empty($customer['is_verified_addhar_number']) ? 'fa-check text-success' : 'fa-times text-danger'}}"></i>
                                        </h5>
                                    </div>
                                </div>
                                <!-- END: Row -->

                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-6  h4 text-primary-dark">Is Complete Check Eligibility</h5>
                                    <div class="col-sm-6">
                                        <h5 class=" text-muted h4">
                                            <i class="fad {{ !empty($customer['is_complete_check_eligibility']) ? 'fa-check text-success' : 'fa-times text-danger'}}"></i>
                                        </h5>
                                    </div>
                                </div>
                                <!-- END: Row -->

                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-6  h4 text-primary-dark">Is Complete Kyc</h5>
                                    <div class="col-sm-6">
                                        <h5 class=" text-muted h4">
                                            <i class="fad {{ !empty($customer['is_complete_kyc']) ? 'fa-check text-success' : 'fa-times text-danger'}}"></i>
                                        </h5>
                                    </div>
                                </div>
                                <!-- END: Row -->

                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-6  h4 text-primary-dark">Is Complete Profile Details</h5>
                                    <div class="col-sm-6">
                                        <h5 class=" text-muted h4">
                                            <i class="fad {{ !empty($customer['is_complete_profile_details']) ? 'fa-check text-success' : 'fa-times text-danger'}}"></i>
                                        </h5>
                                    </div>
                                </div>
                                <!-- END: Row -->

                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-6  h4 text-primary-dark">Is Complete Reference Details</h5>
                                    <div class="col-sm-6">
                                        <h5 class=" text-muted h4">
                                            <i class="fad {{ !empty($customer['is_complete_reference_details']) ? 'fa-check text-success' : 'fa-times text-danger'}}"></i>
                                        </h5>
                                    </div>
                                </div>
                                <!-- END: Row -->

                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-6  h4 text-primary-dark">Is Verified</h5>
                                    <div class="col-sm-6">
                                        <h5 class=" text-muted h4">
                                            <i class="fad {{ !empty($customer['is_verified']) ? 'fa-check text-success' : 'fa-times text-danger'}}"></i>
                                        </h5>
                                    </div>
                                </div>
                                <!-- END: Row -->

                                <!-- Row -->
                                <div class="row mb-3">
                                    <h5 class="col-sm-6  h4 text-primary-dark">Is Active</h5>
                                    <div class="col-sm-6">
                                        <h5 class=" text-muted h4">
                                            <i class="fad {{ !empty($customer['is_active']) ? 'fa-check text-success' : 'fa-times text-danger'}}"></i>
                                        </h5>
                                    </div>
                                </div>
                                <!-- END: Row -->


                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title h4">Images</h2>
                        </div>
                        <div class="card-body">
                            <!-- Gallery -->
                            <div id="fancyboxGallery" class="js-fancybox row justify-content-sm-center gx-3">
                                <!-- Card -->
                                @if(!empty($customer['pan_card_image']))
                                    <div class="col-6 col-sm-4 col-md-3 mb-3 mb-lg-5">
                                        <div class="card card-sm">
                                            <img class="card-img-top" src="{{$customer['pan_card_image']}}" alt="Image Description">
                                            <div class="card-body">
                                                <div class="row col-divider text-center">
                                                    <div class="col">
                                                        <a class="" href="{{$customer['pan_card_image']}}"  target="_blank"> Pan Card Image </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <!-- End: Card -->
                                <!-- Card -->
                                @if(!empty($customer['addhar_card_image_front']))
                                    <div class="col-6 col-sm-4 col-md-3 mb-3 mb-lg-5">
                                        <div class="card card-sm">
                                            <img class="card-img-top" src="{{$customer['addhar_card_image_front']}}" alt="Image Description">
                                            <div class="card-body">
                                                <div class="row col-divider text-center">
                                                    <div class="col">
                                                        <a class="" href="{{$customer['addhar_card_image_front']}}"  target="_blank"> Addhar Card Image Front </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <!-- End: Card -->
                                <!-- Card -->
                                @if(!empty($customer['addhar_card_image_back']))
                                    <div class="col-6 col-sm-4 col-md-3 mb-3 mb-lg-5">
                                        <div class="card card-sm">
                                            <img class="card-img-top" src="{{$customer['addhar_card_image_back']}}" alt="Image Description">
                                            <div class="card-body">
                                                <div class="row col-divider text-center">
                                                    <div class="col">
                                                        <a class="" href="{{$customer['addhar_card_image_back']}}"  target="_blank"> Addhar Card Image Back </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <!-- End: Card -->

                                <!-- Card -->
                                @if(!empty($customer['passport_image']))
                                    <div class="col-6 col-sm-4 col-md-3 mb-3 mb-lg-5">
                                        <div class="card card-sm">
                                            <img class="card-img-top" src="{{$customer['passport_image']}}" alt="Image Description">
                                            <div class="card-body">
                                                <div class="row col-divider text-center">
                                                    <div class="col">
                                                        <a class="" href="{{$customer['passport_image']}}"  target="_blank"> Passport Image </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <!-- End: Card -->

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sticky Block End Point -->
            </div>
        </div>
    </div>
@endsection


@section('script')
@endsection
