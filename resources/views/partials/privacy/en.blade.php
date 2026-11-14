<div class="flex flex-col gap-6">
    <div>
        <flux:heading size="xl" level="1">Privacy policy</flux:heading>
        <flux:text class="mt-1">Last updated: {{ $lastUpdated }}</flux:text>
    </div>

    <flux:text>
        This app lets you follow your order at the {{ $controllerName }} kitchen and tells you as soon as your food is
        ready. We want to know as little about you as possible to do that. You do not need an account and we do not ask
        for your name or phone number. This policy explains which data we do use, why, and how quickly we delete it
        again. It follows the EU General Data Protection Regulation (GDPR, in Dutch: AVG).
    </flux:text>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Who is responsible?</flux:heading>
        <flux:text>
            {{ $controllerName }} is the controller of the data in this app. {{ $processorName }} builds and runs the
            app on behalf of {{ $controllerName }} and acts as its processor.
            @if ($contactEmail)
                Send questions or requests about your data to
                <flux:link href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</flux:link>.
            @endif
        </flux:text>
    </section>

    <section class="flex flex-col gap-3">
        <flux:heading size="lg" level="2">Which data do we use and why?</flux:heading>

        <div>
            <flux:heading level="3">Your order number</flux:heading>
            <flux:text>
                We use the number on your receipt to follow your order. The number itself says nothing about who you
                are and is given to a new order after {{ $reuseHours }} hours. We keep order numbers, times and ordered
                products without any personal data for statistics on how busy the kitchen is.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Your email address (only if you choose to)</flux:heading>
            <flux:text>
                If you enter your email address, we send you one email as soon as your order is ready. We use the
                address for nothing else: no newsletter, no marketing, and we do not link it to any other data. The
                legal basis is your consent (Article 6(1)(a) GDPR).
            </flux:text>
            <flux:text class="mt-2">
                We store the address encrypted with your order and <strong>delete it right after the email has been
                sent</strong>. If no email is sent, we delete the address as soon as you tap Cancel or Remove, as soon as
                the order is picked up or closed, and in any case within {{ $reuseHours + 1 }} hours. If sending fails,
                we delete the address as well.
            </flux:text>
            <flux:text class="mt-2">
                We use an email service to deliver the message. It only processes your address to deliver the email and
                may keep a short delivery log for security and troubleshooting, under the data processing agreement we
                have with that service.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Push notifications</flux:heading>
            <flux:text>
                If you allow notifications in your browser, we store a technical address of your browser (a push
                subscription) with your order. It contains no name or phone number. The legal basis is your consent,
                which you give and can withdraw in your browser. We delete the subscription as soon as your order is
                picked up, and at the latest {{ $readyTimeout }} minutes after it was ready.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Feedback</flux:heading>
            <flux:text>
                If you give feedback, we store your score, your optional comment and some technical context, such as
                the waiting time and the type of device. This cannot be linked to you as a person, so please do not put
                personal details in your comment. We use feedback to improve the kitchen and the app (legitimate
                interest, Article 6(1)(f) GDPR).
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Visitor statistics</flux:heading>
            <flux:text>
                To see how the app is used, we use Umami, a privacy-friendly analytics service that {{ $processorName }}
                hosts itself. Umami uses no cookies, does not store IP addresses and does not follow you across other
                websites. We remove order numbers from page addresses before they are sent. The legal
                basis is our legitimate interest. To opt out, open the app once with <code>?analytics=off</code> after
                the address.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Storage on your own device</flux:heading>
            <flux:text>
                The app keeps a few functional settings in your own browser's storage, for example that you dismissed a
                tip or already gave feedback. This data does not leave your device and you can remove it by clearing the
                site data in your browser. No tracking cookies are used.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Technical data</flux:heading>
            <flux:text>
                Like any website, our server receives your IP address with every request. This is needed to run and
                protect the app, for example to limit abuse of the email form. The font is loaded from Bunny Fonts, a
                European service that does not store IP addresses.
            </flux:text>
        </div>
    </section>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Do we share your data?</flux:heading>
        <flux:text>
            We do not sell your data or share it with others for their own purposes. Only the parties that run the app
            for us (hosting and the email service) process data, and only on our instructions. We choose providers that
            process data within the European Economic Area.
        </flux:text>
    </section>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Security</flux:heading>
        <flux:text>
            The app only works over an encrypted connection (HTTPS). We store email addresses encrypted and only for as
            long as needed. The kitchen screens never show an email address.
        </flux:text>
    </section>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Your rights</flux:heading>
        <flux:text>
            You have the right to access, correct, delete, restrict, port and object to the processing of your data.
            You can withdraw your consent at any time, for example by tapping Remove or Cancel. Because we delete your
            email address right after use and know nothing else about you, we usually no longer hold anything about
            you. We do not make decisions about you based on automated processing.
        </flux:text>
        <flux:text>
            If you disagree with how we handle your data, please let us know. You also have the right to file a
            complaint with the Dutch Data Protection Authority, the
            <flux:link href="https://autoriteitpersoonsgegevens.nl/en" target="_blank" rel="noopener">Autoriteit Persoonsgegevens</flux:link>.
        </flux:text>
    </section>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Changes</flux:heading>
        <flux:text>
            When the app changes, we update this policy. The date at the top shows when that last happened.
        </flux:text>
    </section>
</div>
