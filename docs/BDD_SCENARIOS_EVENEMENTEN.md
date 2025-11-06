# BDD Scenario's - Evenementen Beheer (Admin/Organisator)

## Feature: Evenement Aanmaken (CREATE)

### Happy Flow
**Scenario: Succesvol een nieuw evenement aanmaken**
```gherkin
Gegeven ik ben ingelogd als organisator (organisator@sneakerness.nl)
En ik sta op de evenementen overzicht pagina
Wanneer ik klik op "Nieuw Evenement"
En ik vul de volgende gegevens in:
  | Veld                        | Waarde                        |
  | Naam                        | Sneakerness Test Event 2026   |
  | Datum                       | 15-01-2026                    |
  | Starttijd                   | 10:00                         |
  | Eindtijd                    | 18:00                         |
  | Einddatum                   | 15-01-2026                    |
  | Locatie                     | Test Locatie Amsterdam        |
  | Ticket Prijs                | 25.00                         |
  | Aantal Tickets per Tijdslot | 100                           |
  | Beschikbare Stands          | 10                            |
En ik klik op "Opslaan"
Dan zie ik de melding "Evenement 'Sneakerness Test Event 2026' is succesvol aangemaakt!"
En het nieuwe evenement staat in de lijst
En het evenement heeft status "Actief"
```

### Unhappy Flows

**Scenario: Evenement aanmaken met datum in het verleden**
```gherkin
Gegeven ik ben ingelogd als organisator
En ik sta op de nieuwe evenement pagina
Wanneer ik een datum in het verleden invul (bijvoorbeeld 01-01-2024)
En ik klik op "Opslaan"
Dan zie ik de foutmelding "Datum moet vandaag of in de toekomst zijn"
En het evenement wordt niet aangemaakt
```

**Scenario: Evenement aanmaken met ontbrekende verplichte velden**
```gherkin
Gegeven ik ben ingelogd als organisator
En ik sta op de nieuwe evenement pagina
Wanneer ik alleen de naam invul: "Test Event"
En ik laat datum, locatie en ticket prijs leeg
En ik klik op "Opslaan"
Dan zie ik foutmeldingen voor de verplichte velden:
  - "Datum is verplicht"
  - "Locatie is verplicht"
  - "Ticket prijs is verplicht"
En het evenement wordt niet aangemaakt
```

**Scenario: Evenement aanmaken met negatieve waardes**
```gherkin
Gegeven ik ben ingelogd als organisator
En ik sta op de nieuwe evenement pagina
Wanneer ik invul:
  | Aantal Tickets per Tijdslot | -10  |
  | Beschikbare Stands          | -5   |
  | Ticket Prijs                | -2.5 |
En ik klik op "Opslaan"
Dan zie ik foutmeldingen:
  - "Minimaal 1 ticket per tijdslot"
  - "Beschikbare stands kan niet negatief zijn"
  - "Ticket prijs moet minimaal €0.00 zijn"
```

---

## Feature: Evenement Wijzigen (EDIT/UPDATE)

### Happy Flow
**Scenario: Succesvol een evenement wijzigen zonder actieve relaties**
```gherkin
Gegeven ik ben ingelogd als organisator
En er bestaat een evenement "Toekomstig Event" zonder actieve tickets of stands
En ik sta op de evenementen overzicht pagina
Wanneer ik klik op "Bewerk" bij het evenement
En ik wijzig de naam naar "Gewijzigd Toekomstig Event"
En ik wijzig de locatie naar "Nieuwe Locatie"
En ik klik op "Bijwerken"
Dan zie ik de melding "Evenement 'Gewijzigd Toekomstig Event' is succesvol bijgewerkt!"
En de wijzigingen zijn opgeslagen
```

### Unhappy Flows

**Scenario: Evenement met actieve tickets proberen te wijzigen**
```gherkin
Gegeven ik ben ingelogd als organisator
En er bestaat een evenement "Event met Tickets" 
En dit evenement heeft 5 actieve tickets (status: betaald of actief)
Wanneer ik probeer dit evenement te bewerken
En ik probeer de datum te wijzigen
En ik klik op "Bijwerken"
Dan zie ik de foutmelding "Dit evenement heeft actieve tickets en kan niet meer worden gewijzigd. Neem contact op met support."
En de wijzigingen worden niet opgeslagen
```

**Scenario: Evenement met gereserveerde stands proberen te wijzigen**
```gherkin
Gegeven ik ben ingelogd als organisator
En er bestaat een evenement "Event met Stands"
En dit evenement heeft 3 verhuurde stands
Wanneer ik probeer dit evenement te bewerken
En ik probeer kritieke velden te wijzigen
En ik klik op "Bijwerken"
Dan zie ik de foutmelding "Dit evenement heeft actieve stands en kan niet meer worden gewijzigd."
En de wijzigingen worden niet opgeslagen
```

**Scenario: Evenement dat al is afgelopen proberen te wijzigen**
```gherkin
Gegeven ik ben ingelogd als organisator
En er bestaat een evenement "Afgelopen Event" met einddatum in het verleden
Wanneer ik probeer dit evenement te bewerken
Dan zie ik de foutmelding "Dit evenement is al afgelopen en kan niet meer worden gewijzigd."
En ik word teruggestuurd naar het overzicht
```

**Scenario: Evenement wijzigen met ongeldige data**
```gherkin
Gegeven ik ben ingelogd als organisator
En ik bewerk een evenement zonder actieve relaties
Wanneer ik de ticket prijs verander naar een negatief getal (-10)
En ik klik op "Bijwerken"
Dan zie ik de foutmelding "Ticket prijs moet minimaal €0.00 zijn"
En de wijzigingen worden niet opgeslagen
```

---

## Feature: Evenement Verwijderen (DELETE)

### Happy Flow
**Scenario: Succesvol een evenement deactiveren zonder actieve relaties**
```gherkin
Gegeven ik ben ingelogd als organisator
En er bestaat een evenement "Leeg Event" zonder tickets of stands
En ik sta op de evenementen overzicht pagina
Wanneer ik klik op "Deactiveer" bij het evenement
En ik bevestig de actie in het dialoog
Dan zie ik de melding "Evenement 'Leeg Event' is succesvol gedeactiveerd!"
En het evenement heeft nu status "Inactief"
En het evenement is nog steeds zichtbaar in de lijst (met grijze kleur)
```

### Unhappy Flows

**Scenario: Evenement met actieve tickets proberen te verwijderen**
```gherkin
Gegeven ik ben ingelogd als organisator
En er bestaat een evenement "Populair Event"
En dit evenement heeft 20 actieve tickets (betaald)
Wanneer ik probeer dit evenement te deactiveren
En ik bevestig de actie
Dan zie ik de waarschuwing "Evenement 'Populair Event' heeft nog 20 actieve tickets en kan niet worden gedeactiveerd."
En het evenement blijft actief
```

**Scenario: Evenement met verhuurde stands proberen te verwijderen**
```gherkin
Gegeven ik ben ingelogd als organisator
En er bestaat een evenement "Event met Stands"
En dit evenement heeft 5 verhuurde stands
Wanneer ik probeer dit evenement te deactiveren
En ik bevestig de actie
Dan zie ik de waarschuwing "Evenement 'Event met Stands' heeft nog 5 verhuurde stands en kan niet worden gedeactiveerd."
En het evenement blijft actief
```

**Scenario: Evenement met zowel tickets als stands proberen te verwijderen**
```gherkin
Gegeven ik ben ingelogd als organisator
En er bestaat een evenement "Groot Event"
En dit evenement heeft 10 actieve tickets EN 3 verhuurde stands
Wanneer ik probeer dit evenement te deactiveren
En ik bevestig de actie
Dan zie ik de waarschuwing "Evenement 'Groot Event' heeft nog actieve stands (3) en tickets (10) en kan niet worden gedeactiveerd."
En het evenement blijft actief
```

**Scenario: Evenement dat al bezig is proberen te verwijderen**
```gherkin
Gegeven ik ben ingelogd als organisator
En er bestaat een evenement "Live Event" dat vandaag bezig is
Wanneer ik probeer dit evenement te deactiveren
Dan zie ik de foutmelding "Een lopend evenement kan niet worden gedeactiveerd."
En het evenement blijft actief
```

---

## Testdata Vereisten

Voor het testen van deze scenario's zijn de volgende evenementen nodig in de seeder:

1. **Leeg toekomstig evenement** - Geen tickets, geen stands (voor happy delete)
2. **Event met actieve tickets** - 5+ betaalde tickets (voor unhappy edit/delete)
3. **Event met verhuurde stands** - 3+ verhuurde stands (voor unhappy edit/delete)
4. **Event met beide** - Tickets + stands (voor unhappy edit/delete)
5. **Event vandaag** - Voor "lopend event" scenario
6. **Afgelopen event** - Einddatum in verleden (voor unhappy edit)

---

## Technische Implementatie Details

### Database Checks voor Edit/Delete:
```php
// Check actieve tickets
$activeTickets = $evenement->tickets()
    ->whereIn('status', ['betaald', 'actief'])
    ->count();

// Check verhuurde stands
$verhuurdeStands = $evenement->stands()
    ->where('verhuurd_status', true)
    ->whereNotNull('verkoper_id')
    ->count();

// Check of event afgelopen is
$isAfgelopen = $evenement->isAfgelopen();

// Check of event bezig is
$isBezig = $evenement->isBinnen24Uur() || $isAfgelopen;
```

### Validatie Regels:
- **Create**: Datum moet `after_or_equal:today` zijn
- **Update**: Check voor actieve relaties VOOR update
- **Delete**: Check voor actieve relaties VOOR deactivatie
- **Ticket prijs**: Verplicht, numeric, min:0
- **Tijd velden**: Optioneel maar valideer format als ingevuld
