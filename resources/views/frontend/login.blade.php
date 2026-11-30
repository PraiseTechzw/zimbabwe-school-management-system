<x-guest-layout title="Sign in">
    <div class="mx-auto flex min-h-screen w-full max-w-[1080px] flex-col justify-center px-4 py-10 sm:px-6 lg:grid lg:grid-cols-[1fr_400px] lg:items-center lg:gap-16">
        <section class="mb-10 flex flex-col gap-6 lg:mb-0">
            <div>
                <p class="text-sm font-semibold">School Manager</p>
                <h1 class="mt-4 max-w-xl text-2xl font-semibold tracking-tight">Sign in to your school</h1>
                <p class="mt-4 max-w-lg text-sm text-muted">
                    Use the account issued by your school. Access is limited to the schools linked to your account.
                </p>
            </div>

            <ul class="max-w-lg space-y-2 border-l border-border pl-4 text-[13px] text-muted">
                <li>Accounts are issued by your school administrator.</li>
                <li>One account per person; access follows your assigned role.</li>
                <li>Self-hosted · No third-party scripts or fonts loaded.</li>
            </ul>
        </section>

        <section class="fs-card p-8">
            <h2 class="text-base font-medium">Account</h2>
            <p class="mt-1 text-[13px] text-muted">Enter your email and password.</p>

            <div data-api-error role="alert" hidden
                 class="mt-4 rounded-md border border-negative/30 bg-negative/5 px-3 py-2 text-[13px] text-negative"></div>

            <form data-api-login action="/login" method="post" class="mt-6 space-y-5" novalidate>
                <x-input name="email" label="Email address" type="email" autocomplete="username" required />
                <x-input name="password" label="Password" type="password" autocomplete="current-password" required />
                <x-button type="submit" class="w-full">Sign in</x-button>
            </form>
        </section>
    </div>
</x-guest-layout>
