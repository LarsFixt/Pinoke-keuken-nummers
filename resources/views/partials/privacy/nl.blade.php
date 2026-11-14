<div class="flex flex-col gap-6">
    <div>
        <flux:heading size="xl" level="1">Privacyverklaring</flux:heading>
        <flux:text class="mt-1">Laatst bijgewerkt: {{ $lastUpdated }}</flux:text>
    </div>

    <flux:text>
        Met deze app volg je je bestelling bij de keuken van {{ $controllerName }} en krijg je een seintje zodra je eten
        klaarstaat. We willen daarvoor zo min mogelijk over je weten. Je hebt geen account nodig en we vragen niet
        naar je naam of telefoonnummer. In deze verklaring lees je welke gegevens we toch gebruiken, waarom, en hoe
        snel we ze weer verwijderen. Deze verklaring volgt de Algemene verordening gegevensbescherming (AVG).
    </flux:text>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Wie is verantwoordelijk?</flux:heading>
        <flux:text>
            {{ $controllerName }} is verwerkingsverantwoordelijke voor de gegevens in deze app.
            {{ $processorName }} bouwt en beheert de app in opdracht van {{ $controllerName }} en is daarbij verwerker.
            @if ($contactEmail)
                Vragen of verzoeken over je gegevens stuur je naar
                <flux:link href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</flux:link>.
            @endif
        </flux:text>
    </section>

    <section class="flex flex-col gap-3">
        <flux:heading size="lg" level="2">Welke gegevens gebruiken we en waarom?</flux:heading>

        <div>
            <flux:heading level="3">Je bestelnummer</flux:heading>
            <flux:text>
                Het nummer op je bon gebruiken we om je bestelling te volgen. Het nummer zegt op zichzelf niets over wie
                je bent en wordt na {{ $reuseHours }} uur aan een nieuwe bestelling gegeven. Bestelnummers, tijden en
                bestelde producten bewaren we zonder persoonsgegevens voor statistiek over de drukte in de keuken.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Je e-mailadres (alleen als je daarvoor kiest)</flux:heading>
            <flux:text>
                Vul je je e-mailadres in, dan sturen we je één e-mail zodra je bestelling klaarstaat. We gebruiken het
                adres voor niets anders: geen nieuwsbrief, geen reclame en we koppelen het niet aan andere gegevens.
                De grondslag is je toestemming (artikel 6 lid 1 sub a AVG).
            </flux:text>
            <flux:text class="mt-2">
                We bewaren het adres versleuteld bij je bestelling en <strong>verwijderen het direct nadat de e-mail is
                verstuurd</strong>. Wordt er geen e-mail verstuurd, dan verwijderen we het adres zodra je op Annuleren of
                Verwijderen tikt, zodra de bestelling is afgehaald of gesloten, en in elk geval binnen
                {{ $reuseHours + 1 }} uur. Lukt het versturen niet, dan verwijderen we het adres ook.
            </flux:text>
            <flux:text class="mt-2">
                Voor het bezorgen van de e-mail gebruiken we een e-maildienst. Die verwerkt je adres alleen om de e-mail
                af te leveren en kan voor de beveiliging en foutopsporing kort een verzendlog bijhouden, volgens de
                verwerkersafspraken die we met die dienst hebben gemaakt.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Pushmeldingen</flux:heading>
            <flux:text>
                Sta je meldingen toe in je browser, dan bewaren we een technisch adres van je browser (een
                push-abonnement) bij je bestelling. Daar staan geen naam of telefoonnummer in. Grondslag is je
                toestemming, die je via je browser geeft en weer kunt intrekken. We verwijderen het abonnement zodra je
                bestelling is afgehaald, en uiterlijk {{ $readyTimeout }} minuten nadat ze klaarstond.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Feedback</flux:heading>
            <flux:text>
                Als je feedback geeft, bewaren we je score, je eventuele opmerking en wat technische context, zoals de
                wachttijd en het type apparaat. Dit is niet aan jou als persoon te koppelen. Zet dus geen
                persoonsgegevens in je opmerking. We gebruiken feedback om de keuken en de app te verbeteren
                (gerechtvaardigd belang, artikel 6 lid 1 sub f AVG).
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Bezoekstatistieken</flux:heading>
            <flux:text>
                Om te zien hoe de app gebruikt wordt, gebruiken we Umami, een privacyvriendelijke statistiekdienst die
                {{ $processorName }} zelf host. Umami gebruikt geen cookies, slaat geen IP-adressen op en volgt je niet
                over andere websites. We halen bestelnummers uit de paginaadressen voordat ze worden
                verstuurd. Grondslag is ons gerechtvaardigd belang. Wil je ook dit niet, open de app dan één keer met
                <code>?analytics=off</code> achter het adres.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Opslag op je eigen apparaat</flux:heading>
            <flux:text>
                De app bewaart een paar functionele gegevens in de opslag van je eigen browser, bijvoorbeeld dat je een
                tip hebt weggeklikt of al feedback hebt gegeven. Die gegevens verlaten je apparaat niet en je kunt ze
                verwijderen door de websitegegevens in je browser te wissen. Er worden geen tracking-cookies geplaatst.
            </flux:text>
        </div>

        <div>
            <flux:heading level="3">Technische gegevens</flux:heading>
            <flux:text>
                Zoals elke website ontvangt onze server je IP-adres bij elk verzoek. Dat is nodig om de app te laten
                werken en te beveiligen, bijvoorbeeld om misbruik van het e-mailformulier te beperken. Het lettertype
                laden we van Bunny Fonts, een Europese dienst die geen IP-adressen opslaat.
            </flux:text>
        </div>
    </section>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Delen we je gegevens?</flux:heading>
        <flux:text>
            We verkopen je gegevens niet en delen ze niet met anderen voor hun eigen doeleinden. Alleen de partijen die
            de app voor ons laten werken (hosting en de e-maildienst) verwerken gegevens, en alleen in onze opdracht.
            We kiezen voor dienstverleners die de gegevens binnen de Europese Economische Ruimte verwerken.
        </flux:text>
    </section>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Beveiliging</flux:heading>
        <flux:text>
            De app werkt alleen via een versleutelde verbinding (HTTPS). E-mailadressen slaan we versleuteld op en
            alleen zolang dat nodig is. De keukenschermen tonen nooit een e-mailadres.
        </flux:text>
    </section>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Je rechten</flux:heading>
        <flux:text>
            Je hebt het recht op inzage, correctie, verwijdering, beperking van de verwerking, overdraagbaarheid en
            bezwaar. Je kunt je toestemming altijd intrekken, bijvoorbeeld door op Verwijderen of Annuleren te tikken.
            Omdat we je e-mailadres direct na gebruik verwijderen en verder niets over je weten, hebben we meestal
            niets meer van je. We nemen geen besluiten over je op basis van geautomatiseerde verwerking.
        </flux:text>
        <flux:text>
            Ben je het niet eens met hoe we met je gegevens omgaan, laat het ons dan weten. Je hebt ook het recht een
            klacht in te dienen bij de
            <flux:link href="https://autoriteitpersoonsgegevens.nl" target="_blank" rel="noopener">Autoriteit Persoonsgegevens</flux:link>.
        </flux:text>
    </section>

    <section class="flex flex-col gap-2">
        <flux:heading size="lg" level="2">Wijzigingen</flux:heading>
        <flux:text>
            Als de app verandert, passen we deze verklaring aan. De datum bovenaan laat zien wanneer dat voor het laatst
            is gebeurd.
        </flux:text>
    </section>
</div>
