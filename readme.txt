=== Eraclito Limit Product Quantity ===
Contributors: alessio.rosi
Tags: woocommerce, product, max quantity
Requires at least: 5.8
Tested up to: 7.1.4
Requires PHP: 7.4
Stable tag: 2.0.3
License: GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
WC requires at least: 5.0
WC tested up to: 11.2.1

Limita la quantità massima acquistabile di un prodotto per ordine e avvisa l'utente se viene raggiunto il limite.

== Description ==

**Eraclito Limit Product Quantity** è un plugin WooCommerce che ti permette di impostare un limite massimo alla quantità acquistabile di ogni prodotto in un singolo ordine. Perfetto per gestire prodotti con disponibilità limitata, offerte speciali o per prevenire acquisti in massa.

## ✨ Caratteristiche Principali

- ✅ **Limite personalizzabile per prodotto**: Imposta un limite diverso per ogni prodotto
- ✅ **Validazione in tempo reale**: L'utente viene avvisato immediatamente se supera il limite
- ✅ **Controllo nel carrello**: Validazione automatica delle quantità nel carrello
- ✅ **Notifiche utente**: Messaggi informativi chiari quando viene raggiunto il limite
- ✅ **Integrazione perfetta**: Si integra nativamente con WooCommerce senza conflitti
- ✅ **Colonna personalizzata**: Visualizza i limiti direttamente nella lista prodotti in admin
- ✅ **Multilingua**: Supporto completo per le traduzioni (italiano predefinito)
- ✅ **Best Practice WordPress**: Codice pulito, sicuro e ben documentato
- ✅ **Architettura OOP**: Struttura modulare basata su classi

## 🎯 Casi d'uso

- Limitare acquisti di prodotti in promozione
- Gestire prodotti con scorte limitate
- Prevenire acquisti in massa da reseller
- Controllare la distribuzione di prodotti esclusivi
- Impostare limiti per prodotti in fase di test

== Installation ==

= Installazione automatica =

1. Accedi alla dashboard di WordPress
2. Vai su Plugin > Aggiungi nuovo
3. Cerca "Eraclito Limit Product Quantity"
4. Clicca su "Installa ora" e poi su "Attiva"

= Installazione manuale =

1. Scarica il file ZIP del plugin
2. Accedi alla dashboard di WordPress
3. Vai su Plugin > Aggiungi nuovo > Carica plugin
4. Seleziona il file ZIP scaricato
5. Clicca su "Installa ora" e poi su "Attiva"

= Dopo l'installazione =

1. Assicurati che WooCommerce sia installato e attivo
2. Vai su Prodotti > Modifica prodotto
3. Nel tab "Generale", troverai il campo "Quantità massima per ordine"

## 🚀 Come Funziona

### Configurazione di un Prodotto

1. Assicurati che WooCommerce sia installato e attivo
2. Vai su **Prodotti > Modifica prodotto**
3. Nel tab **"Generale"**, troverai il campo **"Quantità massima per ordine"**
4. Imposta il limite desiderato (es. 5)
5. Salva il prodotto

### Comportamento Utente

- L'utente vede un messaggio informativo sulla pagina del prodotto
- Il campo quantità ha un limite massimo impostato
- Se l'utente prova a superare il limite, riceve un avviso
- Nel carrello, le quantità vengono validate automaticamente
- Le quantità eccessive vengono ridotte al massimo consentito

== Frequently Asked Questions ==

= Il plugin funziona con tutti i tipi di prodotto? =

Sì, il plugin funziona con prodotti semplici, variabili e tutti i tipi di prodotto supportati da WooCommerce.

= Cosa succede se un utente ha già superato il limite nel carrello? =

Il plugin ridurrà automaticamente la quantità al massimo consentito e mostrerà un messaggio all'utente.

= Posso impostare limiti diversi per prodotti diversi? =

Sì, ogni prodotto può avere il suo limite personalizzato.

= Il limite si applica anche agli ordini multipli? =

No, il limite si applica solo a un singolo ordine. Gli utenti possono effettuare più ordini separati.

= Il plugin è compatibile con altri plugin di WooCommerce? =

Sì, il plugin è progettato per essere compatibile con la maggior parte dei plugin WooCommerce. In caso di problemi, contatta il supporto.

== Screenshots ==

1. Campo personalizzato nella pagina di modifica prodotto
2. Messaggio informativo sulla pagina del prodotto
3. Colonna personalizzata nella lista prodotti in admin
4. Notifica di errore quando viene superato il limite

== Changelog ==

= 2.0.3 =
* Compatibilità WordPress 7.1.4 e WooCommerce 11.2.1
* Dichiarata compatibilità con HPOS e Cart/Checkout a blocchi
* Limite applicato anche nel blocco Carrello (Store API)
* Avviso WooCommerce quando la quantità richiesta supera il limite e viene riportata a quella consentita
* Fix conteggio quantità nel carrello, icona dell'avviso e caricamento CSS in admin
* Aggiunte traduzioni en_US e it_IT

= 2.0.2 =
* Compatibilità Wordpress 7.1
* Compatibilità Woocommerce 11.0.1

= 2.0.1 =
* Compatibilità Wordpress 6.9
* Compatibilità Woocommerce 10.4.3

= 2.0.0 =
* **Ristrutturazione completa del plugin**
* Architettura basata su classi OOP seguendo le best practice WordPress
* Separazione delle responsabilità in classi dedicate (Admin, Frontend, Cart, Assets)
* Sistema di gestione delle traduzioni migliorato
* File POT generato per supporto multilingua
* Validazione migliorata con controlli in tempo reale
* Messaggi utente più chiari e informativi
* Aggiunta colonna personalizzata nella lista prodotti admin
* Codice ottimizzato e documentato con PHPDoc
* Controllo dipendenze WooCommerce all'attivazione
* Gestione assets migliorata con caricamento condizionale
* JavaScript riscritto con pattern modulare
* Compatibilità dichiarata con WooCommerce HPOS
* Sicurezza migliorata con sanitizzazione e validazione dati
* Prefissi costanti per evitare conflitti (ELPQ_)
* Hook personalizzati per sviluppatori (`elpq_loaded`)

= 1.3 =
* First public release

= 1.2 =
* Fix functions names

= 1.1 =
* Initial commit

== Upgrade Notice ==

= 2.0.0 =
Versione completamente riscritta con architettura migliorata e nuove funzionalità. Si consiglia il backup prima dell'aggiornamento. Tutti i dati esistenti verranno preservati.