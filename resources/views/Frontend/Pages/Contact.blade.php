@extends('Frontend.Layout.MasterLayout')
@section('content')
    <section class="blogapp-hero blogapp-animate">
        <div class="container">
            <h1>Get In Touch</h1>
            <p class="text-light opacity-75">Have a project in mind or just want to say hi?</p>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="blogapp-contact-card blogapp-animate">
                <form id="contactForm" action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" name="user_name" value="{{ old('user_name') }}"
                                class="form-control blogapp-input @error('user_name') is-invalid @enderror" id="name"
                                placeholder="John Doe">

                            @error('user_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="form-control blogapp-input @error('email') is-invalid @enderror" id="email"
                                placeholder="john@example.com">

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" name="subject" value="{{ old('subject') }}"
                            class="form-control blogapp-input @error('subject') is-invalid @enderror" id="subject"
                            placeholder="Project Inquiry">

                        @error('subject')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea name="message" class="form-control blogapp-input @error('message') is-invalid @enderror" id="message"
                            rows="5" placeholder="Tell me more about...">{{ old('message') }}</textarea>

                        @error('message')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="blogapp-submit-btn">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <script>
        // অ্যানিমেশন এবং স্ক্রল ইফেক্ট
        window.addEventListener("load", () => {
            document.querySelectorAll(".blogapp-animate").forEach((el, index) => {
                setTimeout(() => el.classList.add("show"), index * 200);
            });
        });

        const navbar = document.getElementById("blogappNavbar");
        window.addEventListener("scroll", () => {
            navbar.classList.toggle("blogapp-shrink", window.scrollY > 80);
        });
    </script>
@endsection
