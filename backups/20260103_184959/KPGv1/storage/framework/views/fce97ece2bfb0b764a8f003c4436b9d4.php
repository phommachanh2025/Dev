
<style>
    <?php echo App\Services\ThemeService::getCssVariables(); ?>

    
    /* Dynamic color classes */
    .bg-primary {
        background-color: var(--primary-color) !important;
    }
    
    .text-primary {
        color: var(--primary-color) !important;
    }
    
    .border-primary {
        border-color: var(--primary-color) !important;
    }
    
    .bg-secondary {
        background-color: var(--secondary-color) !important;
    }
    
    .text-secondary {
        color: var(--secondary-color) !important;
    }
    
    .border-secondary {
        border-color: var(--secondary-color) !important;
    }
    
    /* Button variants */
    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    .btn-primary:hover {
        background-color: rgb(var(--primary-rgb) / 0.9);
        border-color: rgb(var(--primary-rgb) / 0.9);
    }
    
    /* Custom utilities */
    .shadow-primary {
        box-shadow: 0 4px 6px -1px rgb(var(--primary-rgb) / 0.1), 0 2px 4px -1px rgb(var(--primary-rgb) / 0.06);
    }
    
    .ring-primary {
        --tw-ring-color: rgb(var(--primary-rgb) / 0.5);
    }
    
    /* Sidebar theming */
    .sidebar-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, rgb(var(--primary-rgb) / 0.8) 100%);
    }
    
    /* Card hover effects */
    .card-hover:hover {
        border-color: var(--primary-color);
        box-shadow: 0 4px 12px rgb(var(--primary-rgb) / 0.15);
    }
    
    /* Progress bars */
    .progress-primary {
        background-color: var(--primary-color);
    }
    
    /* Links */
    .link-primary {
        color: var(--primary-color);
    }
    
    .link-primary:hover {
        color: rgb(var(--primary-rgb) / 0.8);
    }
</style><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/components/theme-variables.blade.php ENDPATH**/ ?>