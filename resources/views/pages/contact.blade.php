@extends('layouts.main')

@section('title', 'Contact AfriSportPro | Get in Touch')
@section('meta_description', 'Contact AfriSportPro for inquiries, partnership opportunities, or support. We’re here to help you connect with Africa’s leading youth football league.')
@section('meta_keywords', 'contact afrisportpro, football league contact, africa youth football, support, partnership')

@section('content')
<section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px;">
    <img src="page-hero.jpg" class="w-100" style="object-fit: cover; height: 100%;" alt="Hero Background">
    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
        <div class="container-fluid px-3 px-md-5">
            <div class="row">
                <div class="col-md-6 text-white">
                    <h1 class="display-5 fw-bold wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">Get In Touch</h1>

                    <div class="text-white mt-3">
                        Have an inquiry, offer, or want to partner? We’d love to hear from you.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white text-dark">
  <div class="container-fluid">
    <div class="row align-items-start flex-column flex-md-row">
      <!-- Left: Contact Info -->
      <div class="col-md-6 mb-5 mb-md-0 order-2 order-md-1">
        <div class="mb-5">
          <div class="mb-3 mt-4 mt-md-0">
       <svg width="42" height="43" viewBox="0 0 42 43" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect x="0.5" y="1.16675" width="41" height="41" rx="20.5" fill="#F3FBF7"/>
<rect x="0.5" y="1.16675" width="41" height="41" rx="20.5" stroke="#26B86F"/>
<g clip-path="url(#clip0_3166_652)">
<path d="M21 11.6667C26.523 11.6667 31 16.1437 31 21.6667C31 27.1897 26.523 31.6667 21 31.6667H13C12.4696 31.6667 11.9609 31.456 11.5858 31.081C11.2107 30.7059 11 30.1972 11 29.6667V21.6667C11 16.1437 15.477 11.6667 21 11.6667ZM21 23.6667H18C17.7348 23.6667 17.4804 23.7721 17.2929 23.9596C17.1054 24.1472 17 24.4015 17 24.6667C17 24.932 17.1054 25.1863 17.2929 25.3739C17.4804 25.5614 17.7348 25.6667 18 25.6667H21C21.2652 25.6667 21.5196 25.5614 21.7071 25.3739C21.8946 25.1863 22 24.932 22 24.6667C22 24.4015 21.8946 24.1472 21.7071 23.9596C21.5196 23.7721 21.2652 23.6667 21 23.6667ZM24 19.6667H18C17.7451 19.667 17.5 19.7646 17.3146 19.9396C17.1293 20.1146 17.0178 20.3537 17.0028 20.6081C16.9879 20.8626 17.0707 21.1131 17.2343 21.3086C17.3979 21.504 17.6299 21.6296 17.883 21.6597L18 21.6667H24C24.2549 21.6665 24.5 21.5689 24.6854 21.3939C24.8707 21.2189 24.9822 20.9798 24.9972 20.7254C25.0121 20.4709 24.9293 20.2204 24.7657 20.0249C24.6021 19.8295 24.3701 19.7039 24.117 19.6737L24 19.6667Z" fill="#26B86F"/>
</g>
<defs>
<clipPath id="clip0_3166_652">
<rect width="24" height="24" fill="white" transform="translate(9 9.66675)"/>
</clipPath>
</defs>
</svg>

          </div>
          <h5 class="fw-bold mb-2 ">Message Us</h5>
          <p class="text-muted mb-2" style="max-width: 90%;">Have a question, partnership inquiry, or want to join the AfriSportPro community? Our team is here to help you connect with African football talent and opportunities.</p>
          <div class="fw-semibold">info@afrisportpro.com</div>
        </div>
        <div class="mb-5">
          <div class="mb-3">
         <svg width="42" height="43" viewBox="0 0 42 43" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect x="0.5" y="1" width="41" height="41" rx="20.5" fill="#F3FBF7"/>
<rect x="0.5" y="1" width="41" height="41" rx="20.5" stroke="#26B86F"/>
<g clip-path="url(#clip0_3235_8156)">
<path d="M15.8551 11.945C16.9981 12.778 17.8881 13.915 18.6481 15.003L19.0901 15.647L19.5071 16.262C19.7157 16.5667 19.8049 16.9375 19.7576 17.3038C19.7104 17.67 19.5301 18.0061 19.2511 18.248L17.3001 19.697C17.2058 19.765 17.1395 19.865 17.1134 19.9783C17.0873 20.0916 17.1031 20.2105 17.1581 20.313C17.6001 21.116 18.3861 22.312 19.2861 23.212C20.1871 24.112 21.4391 24.95 22.2981 25.442C22.4058 25.5024 22.5326 25.5193 22.6523 25.4892C22.7721 25.4591 22.8758 25.3842 22.9421 25.28L24.2121 23.347C24.4456 23.0368 24.79 22.829 25.1733 22.7672C25.5565 22.7053 25.9489 22.7941 26.2681 23.015L26.9311 23.474C28.1701 24.334 29.5011 25.311 30.5191 26.614C30.6805 26.8218 30.7832 27.0691 30.8165 27.3301C30.8497 27.5912 30.8123 27.8563 30.7081 28.098C29.8711 30.051 27.7531 31.714 25.5501 31.633L25.2501 31.616L25.0171 31.596L24.7591 31.566L24.4781 31.528L24.1731 31.478C24.1197 31.4683 24.0664 31.4583 24.0131 31.448L23.6771 31.376C23.6183 31.3631 23.5597 31.3497 23.5011 31.336L23.1351 31.242L22.7501 31.132L22.3481 31.002C20.5021 30.376 18.1591 29.146 15.7551 26.742C13.3521 24.339 12.1221 21.996 11.4961 20.15L11.3661 19.748L11.2561 19.363L11.1621 18.997L11.0841 18.651C11.0616 18.5426 11.0406 18.4339 11.0211 18.325L10.9711 18.02L10.9311 17.739L10.9021 17.481L10.8821 17.248L10.8661 16.948C10.7851 14.752 12.4661 12.619 14.4101 11.786C14.6441 11.6849 14.9003 11.6465 15.1536 11.6743C15.407 11.7022 15.6487 11.7955 15.8551 11.945ZM23.9901 15.54L24.1061 15.553C24.834 15.6814 25.5026 16.0369 26.016 16.5686C26.5294 17.1004 26.8613 17.781 26.9641 18.513C27.0007 18.7662 26.939 19.0238 26.7915 19.2328C26.644 19.4418 26.422 19.5864 26.1712 19.6367C25.9204 19.687 25.6598 19.6393 25.4431 19.5034C25.2264 19.3675 25.07 19.1537 25.0061 18.906L24.9831 18.791C24.9429 18.5041 24.8204 18.235 24.6305 18.0162C24.4406 17.7974 24.1915 17.6382 23.9131 17.558L23.7581 17.523C23.507 17.4785 23.2824 17.3397 23.1302 17.1351C22.978 16.9304 22.9098 16.6754 22.9394 16.4221C22.969 16.1688 23.0943 15.9364 23.2896 15.7725C23.4849 15.6085 23.7355 15.5253 23.9901 15.54ZM23.9981 12.5C25.5894 12.5 27.1155 13.1321 28.2407 14.2573C29.366 15.3825 29.9981 16.9087 29.9981 18.5C29.9978 18.7549 29.9002 19 29.7252 19.1853C29.5503 19.3707 29.3111 19.4822 29.0567 19.4971C28.8023 19.5121 28.5517 19.4293 28.3563 19.2657C28.1608 19.1021 28.0352 18.8701 28.0051 18.617L27.9981 18.5C27.9985 17.4844 27.6123 16.5067 26.9181 15.7655C26.2238 15.0243 25.2735 14.575 24.2601 14.509L23.9981 14.5C23.7329 14.5 23.4785 14.3946 23.291 14.2071C23.1034 14.0195 22.9981 13.7652 22.9981 13.5C22.9981 13.2348 23.1034 12.9804 23.291 12.7929C23.4785 12.6053 23.7329 12.5 23.9981 12.5Z" fill="#26B86F"/>
</g>
<defs>
<clipPath id="clip0_3235_8156">
<rect width="24" height="24" fill="white" transform="translate(9 9.5)"/>
</clipPath>
</defs>
</svg>

          </div>
          <h5 class="fw-bold mb-2">Call Us</h5>
          <p class="text-muted mb-2" style="max-width: 90%;">Reach out for support, media requests, or to learn more about our platform and services for players, scouts, and clubs.</p>
          <div class="fw-semibold">+234 707 437 9511</div>
        </div>
        <div class="mb-3">
          <div class="mb-3">
    <svg width="42" height="43" viewBox="0 0 42 43" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect x="0.5" y="1.3335" width="41" height="41" rx="20.5" fill="#F3FBF7"/>
<rect x="0.5" y="1.3335" width="41" height="41" rx="20.5" stroke="#26B86F"/>
<g clip-path="url(#clip0_3235_8161)">
<path d="M21 11.8335C23.3869 11.8335 25.6761 12.7817 27.364 14.4695C29.0518 16.1574 30 18.4465 30 20.8335C30 23.9075 28.324 26.4235 26.558 28.2285C25.6755 29.1204 24.7128 29.9291 23.682 30.6445L23.256 30.9345L23.056 31.0675L22.679 31.3075L22.343 31.5125L21.927 31.7545C21.6445 31.9153 21.325 31.9998 21 31.9998C20.675 31.9998 20.3555 31.9153 20.073 31.7545L19.657 31.5125L19.137 31.1925L18.945 31.0675L18.535 30.7945C17.423 30.0418 16.3871 29.1824 15.442 28.2285C13.676 26.4225 12 23.9075 12 20.8335C12 18.4465 12.9482 16.1574 14.636 14.4695C16.3239 12.7817 18.6131 11.8335 21 11.8335ZM21 17.8335C20.606 17.8335 20.2159 17.9111 19.8519 18.0619C19.488 18.2126 19.1573 18.4336 18.8787 18.7122C18.6001 18.9908 18.3791 19.3215 18.2284 19.6854C18.0776 20.0494 18 20.4395 18 20.8335C18 21.2275 18.0776 21.6176 18.2284 21.9815C18.3791 22.3455 18.6001 22.6762 18.8787 22.9548C19.1573 23.2334 19.488 23.4544 19.8519 23.6051C20.2159 23.7559 20.606 23.8335 21 23.8335C21.7956 23.8335 22.5587 23.5174 23.1213 22.9548C23.6839 22.3922 24 21.6291 24 20.8335C24 20.0378 23.6839 19.2748 23.1213 18.7122C22.5587 18.1496 21.7956 17.8335 21 17.8335Z" fill="#26B86F"/>
</g>
<defs>
<clipPath id="clip0_3235_8161">
<rect width="24" height="24" fill="white" transform="translate(9 9.8335)"/>
</clipPath>
</defs>
</svg>

          </div>
          <h5 class="fw-bold mb-2">Our Location</h5>
          <p class="text-muted mb-2" style="max-width: 90%;">Proudly based in Abuja, Nigeria, serving the entire African continent and beyond.</p>
          <div class="fw-semibold">FCT, Abuja, Nigeria</div>
        </div>
      </div>
      <!-- Right: Contact Form -->
      <div class="col-md-6 order-1 order-md-2">
        <div class="mb-4 text-center text-md-start">
          <h2 class="fw-bold" style="line-height:1.1;">Let’s Start a Conversation: Contact Us Today</h2>
          <p class="text-muted mt-2" style="font-size:1.1rem;">Fill out the form below and our team will respond as soon as possible. We look forward to connecting with you!</p>
        </div>
        <form class="row g-3" style="max-width: 100%;" method="POST" action="{{ route('contact.send') }}">
          @csrf
          <div class="col-md-6">
            <label class="form-label fw-semibold">First Name</label>
            <input type="text" name="first_name" class="form-control rounded-pill @error('first_name') is-invalid @enderror" placeholder="First name" value="{{ old('first_name') }}">
            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Last Name</label>
            <input type="text" name="last_name" class="form-control rounded-pill @error('last_name') is-invalid @enderror" placeholder="Last name" value="{{ old('last_name') }}">
            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control rounded-pill @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Message</label>
            <textarea name="message" class="form-control rounded-4 @error('message') is-invalid @enderror" rows="6" placeholder="Type your message here...">{{ old('message') }}</textarea>
            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-12 text-center mt-2">
            <button type="submit" class="btn btn-success rounded-pill px-5 py-2 w-100" style="font-size:1.1rem;">Send Message</button>
          </div>
        </form>
        @if(session('success'))
          <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif
      </div>
    </div>
  </div>
</section>
@endsection
