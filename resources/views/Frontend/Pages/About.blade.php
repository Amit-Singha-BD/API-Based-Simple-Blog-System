@extends('Frontend.Layout.MasterLayout')
@section('content')
    <section class="blogapp-hero blogapp-animate">
        <div class="container">
            <h1>About Us</h1>
            <p class="text-light">Building digital experiences with code and creativity</p>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="blogapp-about-card blogapp-animate">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <p class="text-light opacity-75">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Sint natus corporis dolorum ducimus! Numquam sed non minus unde, distinctio, quae laboriosam mollitia aut repellendus nobis at reprehenderit dolor sunt corporis. Minima veniam adipisci praesentium corporis reiciendis voluptatum modi porro et exercitationem debitis, pariatur dolore esse alias fugit error animi voluptate asperiores velit laboriosam quos dolores rem consequuntur laborum aspernatur! Odio ex ea a non eum earum praesentium pariatur corrupti sunt, quidem at ullam expedita alias quae tenetur cumque nostrum id maxime accusantium, inventore architecto voluptas quis in. Explicabo quas cum quae, aperiam, quis voluptatum voluptatem ab velit laborum, minus beatae ratione saepe autem rem. Sint, sit? Itaque eos fuga accusamus, tempora recusandae cupiditate odio saepe eum, blanditiis optio excepturi architecto ratione. Expedita consequatur deleniti debitis rerum maiores necessitatibus iusto sed ut totam quo ea eos, voluptas consequuntur libero ab corporis tenetur unde dolores culpa itaque, a iste est! Hic molestiae minus numquam ipsum tempore, fuga commodi cum molestias quis accusamus nemo possimus et, aperiam nesciunt quidem itaque recusandae est dolor nostrum, voluptatem ducimus dicta sequi? Eos provident veniam, cumque, laborum voluptatem consequuntur incidunt omnis dolor laboriosam est ab error ipsum et sunt delectus commodi, possimus asperiores nemo aspernatur ex! Mollitia asperiores aspernatur fuga alias quo quae reprehenderit minus, corrupti aliquam quos quam porro debitis explicabo rerum? At sapiente dolores minus velit quibusdam nemo. Suscipit obcaecati accusantium facilis a quam. Reiciendis architecto voluptatem ullam mollitia minus sequi, delectus sunt nulla fuga dolor laborum veniam numquam, placeat quos harum cum excepturi officia?
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // স্ক্রল এবং অ্যানিমেশন হ্যান্ডলার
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
