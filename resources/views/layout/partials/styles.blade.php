<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Poppins', 'sans-serif'],
                },
                colors: {
                    primary: '#0f172a',
                    brand: '#3b82f6',
                },
                animation: {
                    'enter': 'enter 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                },
                keyframes: {
                    enter: {
                        '0%': {
                            opacity: '0',
                            transform: 'translateY(10px)'
                        },
                        '100%': {
                            opacity: '1',
                            transform: 'translateY(0)'
                        },
                    }
                }
            }
        }
    }
</script>
<style>
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .nav-item.active {
        background: linear-gradient(to right, #2563eb, #3b82f6);
        color: white;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        transform: translateX(4px);
    }

    .nav-item.inactive {
        color: #94a3b8;
    }

    .nav-item.inactive:hover {
        background-color: #1e293b;
        color: #e2e8f0;
        transform: translateX(4px);
    }

    .page-content {
        opacity: 0;
        animation: enter 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>
