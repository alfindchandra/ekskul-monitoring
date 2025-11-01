@extends('layouts.homeapp')

@section('title', 'Sistem Monitoring Ekskul SMPN 5 Cepu')

@section('content')
    @include('homepage.sections.hero')
    @include('homepage.sections.galeri')
    @include('homepage.sections.kegiatan')
<script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    // Close mobile menu if open
                    document.getElementById('mobileMenu').classList.add('hidden');
                }
            });
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all cards
        document.querySelectorAll('.card-hover').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease-out';
            observer.observe(card);
        });

        // Gallery Filter Function
        function filterGallery(category) {
            const items = document.querySelectorAll('.gallery-item');
            const filters = document.querySelectorAll('.gallery-filter');
            
            // Update active filter button
            filters.forEach(filter => filter.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter items
            items.forEach(item => {
                if (category === 'all') {
                    item.style.display = 'block';
                    item.style.animation = 'fadeInUp 0.6s ease-out forwards';
                } else {
                    const categories = item.dataset.category.split(' ');
                    if (categories.includes(category)) {
                        item.style.display = 'block';
                        item.style.animation = 'fadeInUp 0.6s ease-out forwards';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
        }
</script>
@endsection