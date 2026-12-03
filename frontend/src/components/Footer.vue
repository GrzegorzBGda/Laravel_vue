<template>
    <footer class="app-footer">
        <div class="container app-footer-inner">
            <ul class="app-footer-links">
                <li>
                    <a href="#">Term</a>
                </li>
                <li>
                    <a href="#">Privacy</a>
                </li>
                <li>
                    <a href="#">FAQs</a>
                </li>
                <li>
                    <a href="#">About</a>
                </li>
            </ul>
            <p class="app-footer-copy">&copy; 2026 ToeDoeList</p>
        </div>
    </footer>
</template>

<style scoped>
.app-footer {
    flex: none;
    padding: 1rem 0;
    border-top: 1px solid var(--app-border);
}

.app-footer-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.25rem;
}

.app-footer-links {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.125rem;
    margin: 0;
    padding: 0;
    list-style: none;
}

.app-footer-links a {
    display: block;
    padding: 0.5rem 0.65rem;
    color: var(--app-muted);
    font-size: 0.875rem;
    text-decoration: none;
    border-radius: 6px;
    transition:
        color 0.15s ease,
        background-color 0.15s ease;
}

.app-footer-links a:hover {
    color: var(--app-text);
    background-color: #e9ebee;
}

.app-footer-links a:focus-visible {
    color: var(--app-text);
    outline: 0;
    box-shadow: 0 0 0 3px var(--app-accent-ring);
}

.app-footer-copy {
    margin: 0;
    color: var(--app-muted);
    font-size: 0.875rem;
}

@media (min-width: 768px) {
    .app-footer-inner {
        flex-direction: row-reverse;
        justify-content: space-between;
    }
}
</style>
