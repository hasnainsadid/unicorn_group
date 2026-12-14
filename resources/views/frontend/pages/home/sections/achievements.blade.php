@if (isset($achievements) && $achievements->isNotEmpty())
    <section id="achievements" class="achievements-section">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Milestones &amp; Recognition</span>
                <h2>Our Achievements</h2>
                <p class="section-sub">A few proud moments that reflect our commitment to excellence.</p>
            </div>
        </div>
        <div class="marquee achievements-marquee" aria-label="Unicorn Group achievements">
            <div class="track achievements-track">
                <div class="track-set">
                    @foreach ($achievements as $achievement)
                        <div class="achievement">
                            <img src="{{ $achievement->url }}" alt="Unicorn Group achievement" loading="lazy">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
