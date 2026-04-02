    <!-- Floating Contact Button -->
    <div class="fixed bottom-8 right-8 z-50">
        <a href="<?= FB_CONTACT_URL ?>" target="_blank" class="flex items-center gap-3 bg-brand text-white px-6 py-4 rounded-full shadow-2xl transition-all hover:scale-110 group">
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
            <span class="font-bold hidden md:block">Chat với Tiji</span>
        </a>
    </div>

    <!-- Footer -->
    <footer class="px-6 py-12 border-t border-brand/10 bg-white/40 mt-20">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="flex flex-col items-center md:items-start gap-2">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full hero-gradient"></div>
                    <span class="text-lg font-extrabold tracking-tight text-textmain">TIJI</span>
                </div>
                <p class="text-gray-400 text-sm">© <?= date('Y') ?> Tiji Shop. Made with ❤️</p>
            </div>
            <div class="flex gap-8 text-sm font-semibold text-gray-500">
                <a href="#" class="hover:text-brand">Chính sách</a>
                <a href="#" class="hover:text-brand">Điều khoản</a>
                <a href="#" class="hover:text-brand">Vận chuyển</a>
            </div>
        </div>
        <div class="max-w-7xl mx-auto mt-6 pt-6 border-t border-brand/10 text-center">
            <p class="text-gray-400 text-sm">
                Made by <span class="font-semibold text-gray-600">Nguyễn Tiến Dũng</span>
                &nbsp;|&nbsp;
                <a href="https://www.facebook.com/nguyen.tien.dung.607341" target="_blank" class="text-brand hover:underline font-semibold">
                    <svg class="w-4 h-4 inline-block -mt-0.5 mr-1 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>Facebook
                </a>
            </p>
        </div>
    </footer>

    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
