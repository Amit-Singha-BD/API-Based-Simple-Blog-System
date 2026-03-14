<footer class="blogapp-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <h5 class="fw-bold">{{ setting()->site_name }}</h5>
                <p class="small text-light opacity-75">{{ setting()->site_description }}</p>
            </div>
            <div class="col-md-3 mb-4">
                <h6 class="fw-bold">Explore</h6>
                <a href="{{ route('home.view') }}">Home</a>
                <a href="{{ route('about.view') }}">About</a>
                <a href="{{ route('contact.view') }}">Contact</a>
            </div>
            <div class="col-md-3 mb-4">
                <h6 class="fw-bold">Socials</h6>
                <a href="{{ setting()->facebook_url }}">Facebook</a>
                <a href="{{ setting()->twitter_url }}">Twitter</a>
                <a href="{{ setting()->instagram_url }}">Instagram</a>
                <a href="{{ setting()->linkedin_url }}">LinkedIn</a>
                
            </div>
        </div>
        <div class="blogapp-footer-bottom">
            © 2026 MyBlog. All rights reserved.
        </div>
    </div>
</footer>