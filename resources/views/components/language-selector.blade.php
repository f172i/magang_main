<!-- Language Selector Component -->
<div class="relative group">
    <button
        type="button"
        class="inline-flex items-center px-3 py-2 text-sm font-medium text-primary-color hover:text-primary-color-dark border border-transparent rounded-md hover:bg-gray-50 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-color transition-colors duration-200"
        id="language-menu-button"
        aria-expanded="false"
        aria-haspopup="true"
        onclick="toggleLanguageDropdown()"
    >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
        </svg>
        @php
            $currentLocale = app()->getLocale();
            $locales = config('app.available_locales');
            $currentLanguage = array_search($currentLocale, $locales) ?: 'English';
        @endphp
        {{ $currentLanguage }}
        <svg class="w-4 h-4 ml-1 transition-transform duration-200 transform group-hover:rotate-180" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
    </button>

    <!-- Dropdown Menu -->
    <div
        class="language-dropdown absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 opacity-0 invisible transform scale-95 transition-all duration-200 ease-out z-50"
        id="language-dropdown"
        role="menu"
        aria-orientation="vertical"
        aria-labelledby="language-menu-button"
    >
        <div class="py-1" role="none">
        
        </div>
    </div>
</div>

<script>
function toggleLanguageDropdown() {
    const dropdown = document.getElementById('language-dropdown');
    const button = document.getElementById('language-menu-button');
    
    if (dropdown.classList.contains('opacity-0')) {
        // Show dropdown
        dropdown.classList.remove('opacity-0', 'invisible', 'scale-95');
        dropdown.classList.add('opacity-100', 'visible', 'scale-100');
        button.setAttribute('aria-expanded', 'true');
    } else {
        // Hide dropdown
        dropdown.classList.add('opacity-0', 'invisible', 'scale-95');
        dropdown.classList.remove('opacity-100', 'visible', 'scale-100');
        button.setAttribute('aria-expanded', 'false');
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('language-dropdown');
    const button = document.getElementById('language-menu-button');
    
    if (!button.contains(event.target) && !dropdown.contains(event.target)) {
        dropdown.classList.add('opacity-0', 'invisible', 'scale-95');
        dropdown.classList.remove('opacity-100', 'visible', 'scale-100');
        button.setAttribute('aria-expanded', 'false');
    }
});

// Close dropdown when pressing Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const dropdown = document.getElementById('language-dropdown');
        const button = document.getElementById('language-menu-button');
        
        dropdown.classList.add('opacity-0', 'invisible', 'scale-95');
        dropdown.classList.remove('opacity-100', 'visible', 'scale-100');
        button.setAttribute('aria-expanded', 'false');
    }
});
</script>
