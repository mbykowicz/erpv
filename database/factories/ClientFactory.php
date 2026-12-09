<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    public function company(): self
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'company',
            'company_name' => $this->faker->randomElement(self::COMPANY_NAMES),
            'first_name' => null,
            'last_name' => null,
        ]);
    }

    private function getName(): array
    {
        $firstName = $this->faker->randomElement(self::FIRST_NAMES);
        $lastName = $this->faker->randomElement(self::LAST_NAMES);

        if (str_ends_with($firstName, 'a')) {
            $lastName = str_ends_with($lastName, 'ski') ? mb_substr($lastName, 0, -1).'a' : $lastName;
        }

        return [
            'firstName' => $firstName,
            'lastName' => $lastName,
        ];
    }

    public function individual(): self
    {
        $name = $this->getName();

        return $this->state(fn (array $attributes) => [
            'type' => 'individual',
            'company_name' => null,
            'first_name' => $name['firstName'],
            'last_name' => $name['lastName'],
        ]);
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->numerify('KL-####-26'),
            'type' => $this->faker->randomElement(['individual', 'company']),
            'company_name' => $this->faker->company(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->randomElement(self::EMAILS),
            'phone' => $this->faker->numerify('+48 ### ### ###'),
            'street' => $this->faker->randomElement(self::STREETS).$this->faker->randomNumber(2),
            'postal_code' => $this->faker->numerify('##-###'),
            'city' => $this->faker->randomElement(self::CITIES),
            'notes' => $this->faker->randomElement([0, 1]) ? $this->faker->randomElement(self::NOTES) : null,
        ];
    }

    private const FIRST_NAMES = [
        'Piotr', 'Krzysztof', 'Tomasz', 'Andrzej', 'Paweł',
        'Michał', 'Jan', 'Marcin', 'Jakub', 'Adam',
        'Łukasz', 'Zbigniew', 'Marek', 'Grzegorz', 'Mateusz',
        'Wojciech', 'Dariusz', 'Mariusz', 'Rafał', 'Robert',
        'Jacek', 'Kamil', 'Sławomir', 'Dawid', 'Maciej',
        'Anna', 'Katarzyna', 'Maria', 'Małgorzata', 'Agnieszka',
        'Barbara', 'Ewa', 'Krystyna', 'Elżbieta', 'Magdalena',
        'Joanna', 'Aleksandra', 'Monika', 'Zofia', 'Teresa',
        'Danuta', 'Natalia', 'Karolina', 'Marta', 'Beata',
        'Dorota', 'Halina', 'Alicja', 'Jadwiga', 'Paulina',
    ];

    private const LAST_NAMES = [
        'Nowak', 'Kowalski', 'Wiśniewski', 'Wójcik', 'Kowalczyk',
        'Kamiński', 'Lewandowski', 'Zieliński', 'Szymański', 'Woźniak',
        'Dąbrowski', 'Kozłowski', 'Jankowski', 'Mazur', 'Kwiatkowski',
        'Wojciechowski', 'Krawczyk', 'Kaczmarek', 'Piotrowski', 'Grabowski',
        'Zając', 'Pawłowski', 'Michalski', 'Król', 'Wieczorek',
        'Jabłoński', 'Wróbel', 'Nowakowski', 'Majewski', 'Olszewski',
        'Stępień', 'Malinowski', 'Jaworski', 'Adamczyk', 'Dudek',
        'Nowicki', 'Pawlak', 'Górski', 'Witkowski', 'Walczak',
        'Sikora', 'Baran', 'Rutkowski', 'Michalak', 'Szewczyk',
        'Ostrowski', 'Tomaszewski', 'Pietrzak', 'Zalewski', 'Wróblewski',
    ];

    private const STREETS = [
        'Słoneczna', 'Kwiatowa', 'Leśna', 'Polna', 'Ogrodowa',
        'Krótka', 'Lipowa', 'Brzozowa', 'Łąkowa', 'Kościelna',
        'Szkolna', 'Sosnowa', 'Zielona', 'Parkowa', 'Akacjowa',
        'Klonowa', 'Dębowa', 'Topolowa', 'Wierzbowa', 'Kasztanowa',
        'Świerkowa', 'Różana', 'Jaśminowa', 'Makowa', 'Chabrowa',
        'Spacerowa', 'Pogodna', 'Spokojna', 'Cicha', 'Miła',
        'Wesoła', 'Górska', 'Dolna', 'Wielicka', 'Zakopiańska',
        'Krakowska', 'Warszawska', 'Mickiewicza', 'Sienkiewicza', 'Słowackiego',
        'Kościuszki', 'Piłsudskiego', 'Reymonta', 'Chopina', 'Kopernika',
        'Przemysłowa', 'Magazynowa', 'Fabryczna', 'Handlowa', 'Rzemieślnicza',
    ];

    private const CITIES = [
        'Kraków', 'Wieliczka', 'Niepołomice', 'Skawina', 'Myślenice',
        'Bochnia', 'Brzesko', 'Tarnów', 'Nowy Sącz', 'Wadowice',
        'Oświęcim', 'Chrzanów', 'Olkusz', 'Miechów', 'Proszowice',
        'Zabierzów', 'Zielonki', 'Michałowice', 'Mogilany', 'Świątniki Górne',
        'Dobczyce', 'Gdów', 'Krzeszowice', 'Alwernia', 'Kalwaria Zebrzydowska',
        'Katowice', 'Tychy', 'Pszczyna', 'Bielsko-Biała', 'Żywiec',
        'Gliwice', 'Mikołów', 'Rybnik', 'Częstochowa', 'Zawiercie',
        'Rzeszów', 'Łańcut', 'Dębica', 'Mielec', 'Krosno',
        'Kielce', 'Jędrzejów', 'Busko-Zdrój', 'Pińczów', 'Wrocław',
        'Poznań', 'Warszawa', 'Piaseczno', 'Pruszków', 'Łódź',
    ];

    private const EMAILS = [
        'piotr.nowak@example.com', 'k.kowalski@example.pl', 'tomasz.wisniewski@example.org', 'andrzej.wojcik@example.net', 'pawel.kowalczyk@example.com',
        'michal.kaminski@example.pl', 'jan.lewandowski@example.com', 'marcin.zielinski@example.pl', 'jakub.szymanski@example.com', 'adam.wozniak@example.org',
        'lukasz.dabrowski@example.com', 'zbigniew.kozlowski@example.net', 'marek.jankowski@example.pl', 'grzegorz.mazur@example.com', 'mateusz.kwiatkowski@example.pl',
        'wojciech.krawczyk@example.com', 'dariusz.kaczmarek@example.org', 'mariusz.piotrowski@example.pl', 'rafal.grabowski@example.com', 'robert.zajac@example.net',
        'jacek.pawlowski@example.com', 'kamil.michalski@example.com', 'slawomir.krol@example.pl', 'dawid.wieczorek@example.pl', 'maciej.jablonski@example.com',
        'anna.nowakowska@example.com', 'katarzyna.majewska@example.pl', 'maria.olszewska@example.org', 'malgorzata.stepien@example.net', 'agnieszka.malinowska@example.com',
        'barbara.jaworska@example.pl', 'ewa.adamczyk@example.com', 'krystyna.dudek@example.org', 'elzbieta.nowicka@example.net', 'magdalena.pawlak@example.com',
        'joanna.gorska@example.pl', 'aleksandra.witkowska@example.com', 'monika.walczak@example.pl', 'zofia.sikora@example.org', 'teresa.baran@example.net',
        'danuta.rutkowska@example.pl', 'natalia.michalak@example.com', 'karolina.szewczyk@example.com', 'marta.ostrowska@example.pl', 'beata.tomaszewska@example.pl',
        'dorota.pietrzak@example.org', 'halina.zalewska@example.net', 'alicja.wroblewska@example.com', 'jadwiga.wrobel@example.pl', 'paulina.wojciechowska@example.com',
        'biuro@trans-bud.example.pl', 'kontakt@meble-dobrek.example.pl', 'sekretariat@stal-met.example.com', 'zamowienia@zloty-klos.example.pl', 'biuro@auto-serwis.example.pl',
        'info@tartak-podhale.example.pl', 'administracja@chlodnie.example.pl', 'biuro@drukarnia-offset.example.pl', 'kontakt@sadownictwo.example.pl', 'zarzad@logistyka.example.pl',
        'p.nowak78@example.com', 'kris.kowal@example.pl', 'tomek.w85@example.com', 'a.wojcik.dom@example.org', 'pawel.k.invest@example.com',
        'm.kaminski.bud@example.net', 'janek.lew@example.pl', 'marcin.z.82@example.com', 'kuba.szym@example.com', 'adam.w.krakow@example.pl',
        'lukasz.dab@example.com', 'zbig.kozlowski@example.org', 'marek.jan.firma@example.com', 'grzesiek.mazur@example.pl', 'mati.kwiat@example.com',
        'wojtek.krawczyk@example.net', 'darek.kaczmarek@example.com', 'mariusz.p.dom@example.pl', 'rafal.grab@example.com', 'rob.zajac@example.pl',
        'jacek.pawl@example.org', 'kamil.mich.it@example.com', 'slawek.krol@example.com', 'dawid.wiecz@example.pl', 'maciek.jablonski@example.com',
        'ania.nowakowska89@example.com', 'kasia.maj@example.org', 'maria.olszewska55@example.pl', 'gosia.stepien@example.com', 'aga.malinowska@example.net',
        'basia.jaworska@example.com', 'ewa.adamczyk.dom@example.pl', 'krystyna.dudek@example.com', 'ela.nowicka@example.pl', 'magda.pawlak90@example.com',
        'asia.gorska@example.com', 'ola.witkowska@example.pl', 'monika.walczak.design@example.com', 'natalia.michalak@example.org', 'karolina.szewczyk.hr@example.com',
    ];

    private const NOTES = [
        'Klient wstępnie zainteresowany instalacją ok. 10 kWp na dachu skośnym (dachówka ceramiczna). Prosił o kontakt po godzinie 16:00.',
        'Dom w trakcie budowy, stan surowy zamknięty. Planowany montaż pompy ciepła na jesień – dobieramy moc z zapasem.',
        'Wysokie rachunki za prąd (ok. 1100 zł/msc) ze względu na klimatyzację i ładowanie auta elektrycznego. Zainteresowany magazynem energii 15 kWh.',
        'Wysłano wstępną ofertę na mikroinwertery Enphase. Klient porównuje jeszcze dwie konkurencyjne wyceny, wracamy z telefonem w czwartek.',
        'Dach dwuspadowy idealnie na południe, brak zacienienia. Przyłącze 3-fazowe, moc umowna 14 kW – nie trzeba występować o zwiększenie.',
        'Obiekt firmowy (hala produkcyjna). Zapotrzebowanie głównie w godzinach 7:00–16:00, idealny profil autokonsumpcji pod instalację 49,9 kWp.',
        'Klient dopytuje o dofinansowanie Mój Prąd oraz ulgę termomodernizacyjną. Przesłano zestawienie wymogów formalnych.',
        'Konieczna wizja lokalna przed ostateczną wyceną – na dachu znajdują się lukarny i komin, trzeba dokładnie rozrysować zacienienie.',
        'Zdecydowany na montaż w tym kwartale. Czeka na uruchomienie kredytu inwestycyjnego w banku.',
        'Klient posiada już starą instalację 4 kWp na starych zasadach (net-metering) i pyta o możliwość rozbudowy na osobnym falowniku z magazynem.',
        'Dach pokryty blachodachówką, kąt nachylenia 35 stopni. Zapas miejsca na południowo-zachodniej połaci na ok. 18 modułów.',
        'Rozmowa z właścicielem chłodni owoców – największe zużycie energii latem, bardzo wysoka opłacalność instalacji bez magazynu.',
        'Klient prosi o przygotowanie dwóch wariantów: budżetowego na falowniku stringowym oraz premium z optymalizacją na poziomie modułu.',
        'Rozdzielnica główna w garażu, ok. 25 metrów trasy kablowej od planowanego miejsca montażu falownika. Wymagane przekucie przez ścianę nośną.',
        'Polecenie od sąsiada (pan Kowalski z Wieliczki). Zależy mu przede wszystkim na estetyce – moduły Full Black.',
        'Firma transportowa z własnym warsztatem i myjnią. Audyt wykazał przekroczenia mocy biernej – warto zaproponować kompensację przy okazji PV.',
        'Klient wyjeżdża na urlop na 2 tygodnie. Umówiony telefon po powrocie w celu dopięcia umowy.',
        'Brak miejsca na dachu (skomplikowana więźba i dużo okien połaciowych). Rozważamy konstrukcję gruntową za budynkiem gospodarczym.',
        'Zainteresowany funkcją zasilania awaryjnego (backup) na wypadek zaników napięcia w sieci – częste wyłączenia w tej okolicy.',
        'Wstępnie zaakceptowana oferta na 12,4 kWp + magazyn 10 kWh. Czekamy na przesłanie skanu warunków przyłączenia z Tauronu.',
        'Klient techniczny, dokładnie analizuje karty katalogowe i warunki gwarancji. Pytał o zabezpieczenia przeciwprzepięciowe typu 1+2.',
        'Gospodarstwo rolne – możliwość skorzystania z ulgi inwestycyjnej w podatku rolnym (25% odliczenia). Właściciel bardzo zainteresowany.',
        'Dach płaski na budynku biurowym (papa termozgrzewalna). Wymagana konstrukcja balastowa bez ingerencji w poszycie.',
        'Klient miał nieprzyjemne doświadczenia z poprzednim wykonawcą, który zniknął z rynku. Duży nacisk na serwis gwarancyjny i lokalną siedzibę firmy.',
        'Projekt powyżej 6,5 kWp – omówiono z klientem konieczność uzgodnienia projektu z rzeczoznawcą ds. ppoż. i zgłoszenia do PSP.',
        'Szybka decyzja – klientowi zależy na montażu przed końcem miesiąca ze względu na rozliczenie kosztów w firmie.',
        'Rozmowa wstępna z żoną klienta. Decyzje podejmują wspólnie, umówione spotkanie na miejscu inwestycji w sobotę o 10:00.',
        'Zużycie roczne na poziomie 8500 kWh. Planowany zakup pompy ciepła w przyszłym roku podniesie zużycie o kolejne 4000 kWh.',
        'Stara instalacja elektryczna w domu (układ TN-C), przed montażem PV konieczna będzie modernizacja rozdzielnicy i wykonanie uziomu.',
        'Oferta zaakceptowana ustnie. Wysłano draft umowy na maila do weryfikacji przed podpisaniem.',
    ];

    private const COMPANY_NAMES = [
        'Mlekovita-Bis Sp. z o.o.',
        'Akapit S.C.',
        'F.H.U. "Korsarz" Marek Zieliński',
        'Vita-Med Sp. z o.o.',
        'P.P.H.U. "Sadpol"',
        'Dworek Krakowski Sp. z o.o.',
        'P.P.H.U. "Pol-Plast" Andrzej Wójcik',
        'Car-Max Tomasz Krawczyk',
        'Prodent S.C.',
        'Kłos Sp. j.',
        'Merkury Sp. z o.o.',
        'Zielony Zakątek S.C.',
        'F.H.U. "Błysk"',
        'Eko-Sad Sp. z o.o.',
        'Flora-Park Sp. z o.o.',
        'Podhale Sp. j.',
        'Olimp Katarzyna Stępień',
        'P.H.U. "Komet"',
        'Arktyka Sp. z o.o.',
        'Złoty Karp S.C.',
        'F.P.H.U. "Gama"',
        'Akademia Malucha Sp. z o.o.',
        'Delikatesy-Bis S.C. Anna i Piotr Mazurowie',
        'Gum-Pol S.C.',
        'Jurajska Perła Sp. z o.o.',
        'Cztery Łapy S.C.',
        'F.H.U. "Albatros"',
        'Beza Magdalena Kowalczyk',
        'Złota Jesień Sp. z o.o.',
        'P.P.H.U. "Textil-Pol"',
        'Aqua-Jet Dawid Rutkowski',
        'Salus Sp. z o.o.',
        'Pomidor-Pol Sp. z o.o.',
        'F.H.U. "Optyk-Lux"',
        'Orzeźwienie Sp. j.',
        'Reha-Med Sp. z o.o.',
        'Komfort Rafał Piotrowski',
        'Atena S.C.',
        'Pod Giewontem Ewa Tomaszewska',
        'P.H.U. "Agro-Ziarno"',
        'Pixel S.C.',
        'F.H.U. "Auto-Szyby" Grzegorz Michalski',
        'Smakosz Sp. j.',
        'Aria Sp. z o.o.',
        'Domowy S.C.',
        'Tęcza Beata Witkowska',
        'F.P.H.U. "Ceramika" Łukasz Baran',
        'Venus Sp. z o.o.',
        'L-ka Artur Górski',
        'Zbożopol Sp. z o.o.',
    ];
}
