<footer class="bg-slate-900 text-white py-10 mt-12 text-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">

            {{-- Company Info --}}
            <div class="text-left">
                <div class="flex items-center mb-3">
                   <img src="{{ asset('images/UAS_LOGO.png') }}" alt="Logo" class="h-12 w-auto">
                    <span class="font-semibold text-lg text-white">UAS Info Pvt. Ltd.</span>
                </div>
                <p class="text-gray-300 leading-relaxed text-sm">
                  We build scalable digital products and innovative solutions tailored to your business needs.
                </p>
            </div>

            {{-- Social Media Icons Centered --}}
            <div class="text-center">
                <h4 class="text-base font-semibold text-white mb-3">Connect with Us</h4>
                <div class="flex justify-center space-x-5 mb-3">
                    <a href="https://www.instagram.com/softgrid_info_pvt_ltd/" target="_blank" class="text-gray-400 hover:text-pink-500">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="https://www.linkedin.com/company/softgrid-info-pvt-ltd" target="_blank" class="text-gray-400 hover:text-blue-500">
                        <i class="fab fa-linkedin text-xl"></i>
                    </a>
                </div>
            </div>

            {{-- Contact Info Right --}}
            <div class="text-right space-y-2">
                <div class="flex justify-end items-center text-gray-300">
                    <i class="fas fa-envelope text-gray-400 mr-2 text-lg"></i>
                    <a href="mailto:info@softgrid.com" class="hover:text-white text-base">hr@UASinfo.in</a>
                </div>
                <div class="flex justify-end items-center text-gray-300">
                    <i class="fas fa-phone text-gray-400 mr-2 text-lg"></i>
                    <a href="tel:+919876543210" class="hover:text-white text-base">020-26123323</a>
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="mt-6 pt-4 border-t border-slate-800 text-center text-sm text-gray-400">
            © 2025 SoftGrid Info Pvt Ltd. All rights reserved.
        </div>
    </div>
</footer>

