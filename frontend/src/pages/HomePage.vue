<template>
    <main class="page home">
        <div class="container">
            <div class="home-inner">
                <span class="home-mark" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor"
                        viewBox="0 0 16 16">
                        <path
                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                    </svg>
                </span>
                <h1 class="home-title">Stay organized, be productive</h1>
                <p class="home-lead">Organize your ideas, and be productive every day.</p>
                <div class="home-actions">
                    <router-link :to="{ name: 'register' }" class="btn btn-primary">Sign up</router-link>
                    <router-link :to="{ name: 'login' }" class="btn btn-outline-secondary">Sign in</router-link>
                </div>

                <ul class="home-points">
                    <li>
                        <h2>Add a task</h2>
                        <p>Type it in and press Enter.</p>
                    </li>
                    <li>
                        <h2>Check it off</h2>
                        <p>Mark a task done when you finish.</p>
                    </li>
                    <li>
                        <h2>Stay focused</h2>
                        <p>Hide completed tasks until you need them.</p>
                    </li>
                </ul>
            </div>
        </div>
    </main>
</template>

<style scoped>
.home-inner {
    max-width: 640px;
    margin: 0 auto;
    text-align: center;
}

.home-mark {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.75rem;
    height: 2.75rem;
    margin-bottom: 1.25rem;
    color: #fff;
    background: var(--app-accent);
    border-radius: 12px;
}

.home-title {
    margin: 0;
    font-size: clamp(1.75rem, 4vw, 2.25rem);
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.15;
}

.home-lead {
    max-width: 28rem;
    margin: 0.75rem auto 0;
    color: var(--app-muted);
    font-size: 1.0625rem;
    line-height: 1.5;
}

.home-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.home-actions .btn {
    min-width: 7.5rem;
    padding: 0.55rem 1.15rem;
}

.home-points {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.75rem;
    margin: 2.5rem 0 0;
    padding: 0;
    list-style: none;
    text-align: left;
}

.home-points li {
    padding: 1rem;
    background: var(--app-surface);
    border: 1px solid var(--app-border);
    border-radius: var(--app-radius);
    box-shadow: var(--app-shadow);
}

.home-points h2 {
    margin: 0 0 0.25rem;
    font-size: 0.9375rem;
    font-weight: 600;
    letter-spacing: -0.01em;
}

.home-points p {
    margin: 0;
    color: var(--app-muted);
    font-size: 0.875rem;
    line-height: 1.45;
}

@media (max-width: 640px) {
    .home-points {
        grid-template-columns: 1fr;
    }
}
</style>
