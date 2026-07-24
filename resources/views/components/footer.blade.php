{{-- =====================================================================
    components/footer.blade.php
    Simple footer showing copyright and current year.
===================================================================== --}}
<footer class="hb-footer">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span>
            &copy; {{ date('Y') }} <strong class="text-brand-dark">HBMS</strong> — Hospital Bed Management System.
        </span>
        <span>
            Built with Laravel & Bootstrap &middot; <a href="https://laravel.com" class="text-decoration-none text-brand">v{{ app()->version() }}</a>
        </span>
    </div>
</footer>
