@extends('backend.master')

@section('content')
    <div class="container overflow-auto pt-2">
        <div>
            <form method="POST" action="{{ route('admin.footer.update') }}">
                @csrf

                <div class="card">
                    <h4 class="card-header">
                        Footer Settings
                    </h4>
            
                    <div class="card-body">
                        <div class="d-flex wrap-container align-items-end" style="gap: .6rem">
                            <div>
                                <span><strong>Footer About: <span class="text-danger">*</span></strong></span>
                                <input type="text" name="footer_about" value="{{ $section->footer_about ?? old('footer_about') }}" class="form-control">
                            </div>
                            <div class="flex-grow-1">
                                <span><strong>Footer Content: <span class="text-danger">*</span></strong></span>
                                <input type="text" name="footer_content" value="{{ $section->footer_content ?? old('footer_content') }}" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex wrap-container align-items-end" style="gap: .6rem">
                            <div>
                                <span><strong>Facebook url: <span class="text-danger">*</span></strong></span>
                                <input type="url" name="facebook_url" value="{{ $section->facebook_url ?? old('facebook_url') }}" class="form-control">
                            </div>

                            <div>
                                <span><strong>Instagram url: <span class="text-danger">*</span></strong></span>
                                <input type="url" name="instagram_url" value="{{ $section->instagram_url ?? old('instagram_url') }}" class="form-control">
                            </div>

                            <div>
                                <span><strong>Twitter url: <span class="text-danger">*</span></strong></span>
                                <input type="url" name="twitter_url" value="{{ $section->twitter_url ?? old('twitter_url') }}" class="form-control">
                            </div>

                            <div>
                                <span><strong>Linkedin url: <span class="text-danger">*</span></strong></span>
                                <input type="url" name="linkedin_url" value="{{ $section->linkedin_url ?? old('linkedin_url') }}" class="form-control">
                            </div>

                        </div>

                        <div class="d-flex wrap-container align-items-end" style="gap: .6rem">
                            <div>
                                <span><strong>About Us: <span class="text-danger">*</span></strong></span>
                                <input type="text" name="about_us" value="{{ $section->about_us ?? old('about_us') }}" class="form-control">
                            </div>
                            <div>
                                <span><strong>Contact Us: <span class="text-danger">*</span></strong></span>
                                <input type="text" name="contact_us" value="{{ $section->contact_us ?? old('contact_us') }}" class="form-control">
                            </div>
                            <div>
                                <span><strong>Case studies: <span class="text-danger">*</span></strong></span>
                                <input type="text" name="case_studies" value="{{ $section->case_studies ?? old('case_studies') }}" class="form-control">
                            </div>
                            <div>
                                <span><strong>Get a quote: <span class="text-danger">*</span></strong></span>
                                <input type="text" name="quote" value="{{ $section->quote ?? old('quote') }}" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex wrap-container align-items-end" style="gap: .6rem">
                            <div>
                                <span><strong>Terms & Service: <span class="text-danger">*</span></strong></span>
                                <input type="text" name="terms_condition" value="{{ $section->terms_condition ?? old('terms_condition') }}" class="form-control">
                            </div>
                            <div>
                                <span><strong>Cookie Policy: <span class="text-danger">*</span></strong></span>
                                <input type="text" name="cookie_policy" value="{{ $section->cookie_policy ?? old('cookie_policy') }}" class="form-control">
                            </div>
                            <div>
                                <span><strong>Privacy Policy: <span class="text-danger">*</span></strong></span>
                                <input type="text" name="privacy_policy" value="{{ $section->privacy_policy ?? old('privacy_policy') }}" class="form-control">
                            </div>
                            <div>
                                <span><strong>Return Policy: <span class="text-danger">*</span> </strong></span>
                                <input type="text" name="return_policy" value="{{ $section->return_policy ?? old('return_policy') }}" class="form-control">
                            </div>
                        </div>

                        <div class="pb-3 mt-4">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @push('script')
        
    @endpush
@endsection