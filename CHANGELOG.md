# Changelog tema Betnero



## 0.12.8

- Nuova home: testata blu con il podio, come nella versione precedente. Gli stili della testata chiara restano, per poter tornare indietro.

## 0.12.7

- Modalità scura per tutti i visitatori: il pulsante con la luna non è più solo per i loggati. Il sito parte sempre chiaro.
- Modalità scura: corretti i riquadri chiari con testo illeggibile (pagine delle slot, Chi siamo, test slot, infografica, una tabella e alcuni articoli).

## 0.12.6

- Modalità scura: le tendine del menu erano bianche con il testo chiaro, ora sono scure.

## 0.12.5

- Nuova home: la riga dei campionati ora la scrive il Radar (core 0.9.315).

## 0.12.4

- Stili e modello a blocchi della nuova home (classi bn-hn), chiaro e scuro. La home in uso non cambia finche' non si sostituisce il contenuto della pagina.

## 0.12.3

- Footer: loghi ADM, 18+ e Gioco Responsabile in una barra unica con l'avviso sul gioco vietato ai minori (richiesta di Andrea). Vale anche per il footer modificato dall'editor.

## 0.12.2

- Da telefono un link piu' largo dello schermo (Casino) allargava la pagina: banner dei cookie e barra in basso uscivano dallo schermo.

## 0.12.1

- Menu da telefono: tolta la voce doppia nelle sezioni ("Tutto su Scommesse" e "Tutte le scommesse" portavano alla stessa pagina).

## 0.12.0

- Testata: posto per il pulsante "Schedina" di betnero-core (dalla 0.9.278), accanto alla ricerca. Sotto i 1100px il logo si sposta a sinistra, accanto al menu.

## 0.11.1

- Modalita' scura visibile solo agli utenti loggati, in prova. Per i visitatori la testata torna com'era nella 0.10.23.

## 0.11.0

- Modalita' scura: pulsante sole/luna accanto alla ricerca. Il sito parte chiaro, la scelta resta nel browser. Il CSS scuro (assets/css/scuro.css) si scarica solo in modalita' scura ed e' generato da tools/scuro.py di betnero-core: va rigenerato a ogni modifica di theme.css.

## 0.10.23

- Testata delle pagine (proposta B): molto piu' bassa, su desktop titolo e autore sulla stessa riga. Le testate con immagine restano com'erano.

## 0.10.22
- Solo numero di versione: nuovo indirizzo del CSS, perche' Cloudflare aveva in memoria la copia vecchia sotto 0.10.21.

## 0.10.21
- Pulsante "torna su": freccia centrata nel cerchio (prima era spostata a destra dal margine interno dei pulsanti).

## 0.10.20

- Menu laterale da telefono con l'utente collegato: niente piu' spazio vuoto in alto dopo aver scorso la pagina (la barra di WordPress scorre via; si nasconde mentre il menu e' aperto).

## 0.10.19

- Menu laterale da telefono sopra la barra dell'offerta in basso e al pulsante Schedina: prima la barra copriva il fondo del menu.

## 0.10.18

- Query Loop dell'Academy (classe bn-academy-query): rispetta il tag o la categoria scelti nel blocco. Prima il filtro veniva tolto e uscivano sempre le ultime pagine dell'Academy.

## 0.10.17

- Barra icone in basso da telefono: piu' spazio sopra le icone (non sono piu' attaccate al bordo).

## 0.10.16

- Riga autore (bn-byline): allineata al testo della pagina. Il margine laterale a 0 la spostava a sinistra rispetto all'H1.

## 0.10.15
- Mobile, utenti collegati: l'header resta attaccato in cima alla pagina (prima scendeva di 46 px lasciando vedere il contenuto sopra).

## 0.10.14
- Articoli: testata alta 160 px su desktop, con immagine a tutta altezza a destra; su mobile testi più piccoli e immagine intera da 150 px accanto al titolo.

## 0.10.13
- Articoli: testata compatta, circa un terzo dell'altezza. Titolo e dati a sinistra, immagine piccola a destra (anche su mobile).

## 0.10.12
- Menu mobile: le voci con HTML nel titolo (es. il colore di "Calcolatore di Rischio") mostrano solo il testo.

## 0.10.11
- Menu mobile: stesse voci del menu da PC, quindi anche lui modificabile da Aspetto > Menu (con Betnero Core 0.9.20 o 0.8.5 e successive). Il pannello si rigenera quando si salva il menu.

## 0.10.10
- Header: menu, ricerca e pannello mobile caricati da assets/js/header.min.js, 5.645 byte invece di 9.606 (-41,2%). Il sorgente header.js resta nel repository.

## 0.10.9
- Menu in alto, Bonus > Ruota dei Bonus: link diretto a /blog/guida-al-casino/ruota-dei-bonus.html invece del vecchio /blog/ruota-dei-bonus.html che faceva 301 (segnalato da Screaming Frog).

## 0.10.8
- Testi degli articoli: le parole e i link lunghi tornano a capo su mobile. La regola usava :is() e il minificatore di Velox la rompeva (stesso problema della 0.10.7).

## 0.10.7
- La regola dei titoli della 0.10.6 non funzionava con il CSS minificato da Velox (toglie lo spazio prima di :is): selettori riscritti per esteso.

## 0.10.6
- Titoli dentro articoli e pagine: ignorati i colori scritti a mano nel testo (soprattutto il giallo del vecchio tema scuro), cosi' tutti i titoli hanno il colore del tema.

## 0.9.0
- Breadcrumb allineato alla colonna del contenuto (prima partiva dal bordo della fascia).

## 0.8.9
- Breadcrumb in italiano anche su autore (nome dell'autore invece di "Archives for"), ricerca e pagina 404.

## 0.8.8
- Breadcrumb: il tema dichiara il supporto al breadcrumb di Yoast, che altrimenti con l'opzione spenta restava vuoto.

## 0.8.7
- Breadcrumb visibile uguale su tutto il sito, sopra l'H1: quello di Yoast (lo stesso del JSON-LD), con "Home" come prima voce. Dentro la prima fascia della pagina, o sopra il contenuto dove la fascia non c'e'. Tolti i breadcrumb sparsi nei template di articoli e archivi.

## 0.8.6
- Elenchi dinamici dentro i blocchi "bn-related" (es. "Ultime Guide dall'Academy" in Contatti): su mobile schede scorrevoli come in home.

## 0.8.5
- Pagine Academy: "Guide Correlate" scorrevoli in orizzontale con il dito su tablet e mobile, con l'estratto di nuovo visibile.

## 0.8.4
- Niente piu' pulsanti rossi al tocco (X del menu, pulsante del menu e altri): il reset del vecchio tema Hello e' ora una copia nel tema senza i colori rosa di link e pulsanti.
- Home su mobile: "Ultimi pronostici", "Ultimi articoli e guide" e "Ultime guide dall'Academy" scorrono in orizzontale con il dito.

## 0.8.3
- Menu mobile: X non piu' rossa al tocco, nome della sezione aperta leggibile, "Altre N voci" funziona (mostra 5 voci, le altre al tocco), mese in minuscolo.

## 0.8.2
- Menu mobile nuovo: pannello da sinistra largo 3/4 (il sito resta visibile scurito), ricerca, scorciatoie Academy e Calcolatore di Rischio, sezioni con icona e sottomenu a fisarmonica, "I migliori del mese" (primi 3 casino). Le voci arrivano dal menu dell'header.
- Menu veloce in basso di nuovo sulle pagine interne (non in home e non dove c'e' la barra di Betnero Core), con icone a linea piu' piccole nei colori del logo.
- Hub dell'Academy: anche li' ultimo aggiornamento, guide correlate e autore.

## 0.8.1
- Accordion (blocco Dettagli): nuova scelta "Titolo come" nella barra laterale dell'editor (Predefinito, Testo semplice, H2, H3, H4). Il titolo della voce diventa un vero titolo per Google, con lo stesso aspetto di prima. Predefinito: H3 nella Guida Betnero della home, testo semplice altrove.

## 0.8.0
- Tolta la barra di icone fissa in basso su mobile (Casino, Live Casino, Slot, Scommesse, Promozioni, Blog). Resta il pulsante "torna su".

## 0.7.9
- Articoli: un solo H1 (il titolo). Gli H1 rimasti nel testo vengono mostrati come H2.

## 0.7.8
- Indice dell'Academy: sottovoci aperte e chiuse con animazione (serve Betnero Core 0.3.4).

## 0.7.7
- Home: stile della sezione "Guida Betnero" (testi della vecchia home in voci apribili su due colonne); il titolo di ogni voce diventa un H3 nella pagina.

## 0.7.6
- Archivi del blog: sidebar larga 241 px come la toplist, più spazio agli articoli.

## 0.7.5
- Blog: pulsanti delle categorie con testo bianco (il vecchio tema li colorava di blu).
- Archivi del blog: sidebar come nel sito originale ("Tutti i nostri contenuti" e "I Migliori Siti di Casinò Online"), articoli su 2 colonne.

## 0.7.4
- Riquadro delle domande nell'header: gli elenchi puntati nelle risposte restano dentro il riquadro.

## 0.7.3
- Blog: categorie principali nell'hub (/blog e sottocategorie) sotto il titolo, con la categoria corrente evidenziata; su mobile su una riga che scorre.

## 0.7.2
- Guide Correlate dell'Academy ordinate per numero di tag in comune (i tag presenti su più di metà delle guide non contano), poi stessa sezione, poi data di aggiornamento.

## 0.7.1
- Academy: in fondo a ogni guida tornano "Ultimo aggiornamento", "Guide Correlate" (prima per tag in comune, poi stessa sezione), box autore e banner che porta alla home dell'Academy.
- Tag attivi anche sulle pagine, per scegliere le guide correlate.

## 0.6.8
- Pagine convertite: stili per colonne affiancate (.bn-cols), riquadri colorati (.bn-box), schede autore (.bn-author-card) e testo centrato (.bn-center); immagini ridimensionate come nell'originale.
- Guide correlate su mobile: schede che scorrono in orizzontale invece di 4 colonne strette.

## 0.6.7
- Indice dell'Academy: anche le voci principali con peso normale.

## 0.6.6
- Sidebar articoli: larga 241 px come in produzione, pulsante "Vai al sito" accanto al logo.
- Indice dell'Academy: link con peso normale come in produzione.

## 0.6.5
- Academy: sidebar "Indice dell'Academy" a sinistra come nel sito originale (stesse voci e sottovoci del menu Academy, sezione corrente aperta, voce corrente evidenziata), fissa durante lo scorrimento, nascosta su tablet e mobile.
- Articoli: la sidebar non è più fissa, come nell'originale. Il contenuto della sidebar arriva da Betnero Core 0.2.9.

## 0.6.4
- Calcolatore di Rischio: anche lo stile è un file del tema (assets/css/risk-calculator.css), caricato solo sulla sua pagina.

## 0.6.3
- Calcolatore di Rischio: lo script è ora un file del tema (assets/js/risk-calculator.js), caricato solo sulla pagina del calcolatore ed escluso dal ritardo di Velox. In linea nella pagina veniva rovinato dai filtri del contenuto e, sullo staging, era marcato per WP Rocket (che è spento) e non partiva.

## 0.6.2
- Barra icone mobile come nel sito originale: non compare sulle recensioni (indice e singole) e sulle pagine dell'Academy; c'è su tutte le altre, home compresa. Filtro betnero_mobile_bar_enabled per cambiarlo.
- "Torna su" e barra "Vai al sito" si posizionano in base alla presenza della barra icone.

## 0.6.1
- Barra icone fissa in basso su mobile (Casino, Live Casino, Slot, Scommesse, Promozioni, Blog) direttamente nel tema, su tutte le pagine; la voce della sezione corrente è evidenziata. Il vecchio popup Elementor/JetPopup della barra viene nascosto.
- Pulsante "torna su" in basso a destra: compare dopo un po' di scroll e riporta in cima con uno scorrimento morbido.
- Su mobile la barra "Vai al sito" dell'operatore si appoggia sopra la barra icone.

## 0.6.0
- Header sempre fisso in alto (sticky) su desktop e mobile: prima lo sticky era sul gruppo interno e non funzionava.
- Header mobile: menu a sinistra, logo al centro, cerca a destra; la ricerca si apre in una fascia bianca sotto l'header.
- Home: hero compatta come in produzione. Titolo più piccolo e a sinistra, una sola riga chiusa "Le domande più frequenti sui siti di gioco online" che contiene le 5 FAQ, numeri su una riga, podio ridotto (nascosto su mobile). Pattern "Home Betnero" aggiornato.

## 0.5.9
- Pagine convertite: articolo largo quanto tabelle e classifica (1200 px).
- Ricerca nell'header: il campo si apre sopra l'header senza spostare il menu (prima lo spingeva a sinistra e alla chiusura scivolava indietro); pulsante x per chiuderlo; bordo blu al posto del contorno nero.
- Menu mobile: sottomenu chiusi, si aprono a tendina con la freccia.
- Academy nel menu con più spazio interno.
- Nuovo script assets/js/header.js, escluso dal ritardo di Velox Optimizer.

## 0.5.8
- Guide correlate: immagine delle card intera, non più tagliata.

## 0.5.7
- Stili per le pagine convertite da Elementor: fascia in alto con sfumatura blu, titolo e testo bianchi e immagine a destra (.bn-ph); articolo con larghezza di lettura, titoli e tabelle nello stile Betnero (.bn-article); card delle guide correlate (.bn-related).

## 0.5.6
- Corretto un difetto dei colori: il colore della palette "text" generava la classe has-text-color, che WordPress mette su ogni testo colorato, e forzava tutti i testi colorati al grigio #333 (es. titolo bianco della fascia blu negli archivi). Il colore ora si chiama "testo".
- Nessuno spazio bianco tra l'header e la fascia blu (o il contenuto) che segue.
- Menu: Academy in evidenza con il pulsante con bordo blu; il Calcolatore di Rischio torna in arancione come nel vecchio sito.

## 0.5.5
- FAQ della hero: durante la chiusura animata (Betnero Core 0.2.3) l'icona torna subito da × a +.

## 0.5.4
- Home: la riga dei numeri resta dentro i margini della pagina (larga quanto FAQ e podio).

## 0.5.3
- Home: podio allineato in alto con le FAQ; i numeri del sito in una riga unica sotto FAQ e podio, a tutta larghezza (su mobile due per riga).

## 0.5.2
- Home: titolo e sottotitolo della hero a tutta larghezza, centrati, tutti bianchi e con il titolo più piccolo; sotto restano FAQ e numeri a sinistra e podio a destra.
- Sfumatura della hero più scura (dal blu del logo al blu notte).

## 0.5.1
- Home: hero centrata nella pagina (prima era allineata a sinistra).
- Pulsanti pieni con testo bianco anche dove il reset del vecchio tema colorava i link (es. "Apri il calcolatore").

## 0.5.0
- Colore principale: il blu del logo (#3C95D1), con un blu più scuro per i link (#226FA6) e per il passaggio del mouse (#2F7FB6). Nuovi colori "Inchiostro" (#0A1222) e "Blu per testi".
- Nuova home (pattern "Home Betnero"): hero con sfumatura dal blu chiaro al blu scuro, FAQ, numeri del sito e podio; classifica a schede; metodologia; ultimi pronostici; fascia del Calcolatore di Rischio; blog; Academy; gioco responsabile. Usa i blocchi di Betnero Core 0.2.0.
- Footer scuro.
- Header: "Calcolatore di Rischio" come pulsante con bordo blu.
- Tag della versione creato in automatico da GitHub Actions a ogni push su main.

## 0.4.0
- Con il plugin Betnero Core attivo, i blocchi tabella e toplist li registra il plugin (dati dagli Operatori invece che da JetEngine). Senza plugin il tema funziona come prima.
- Codice dell'Academy spostato in inc/academy.php.

## 0.3.4
- Aggiunto questo changelog. Prima versione pubblicata con Git Updater.

## 0.3.3
- Collegamento al repository GitHub per Git Updater.

## 0.3.2
- Card degli articoli: immagini a tutta larghezza.

## 0.3.1
- Home: sezioni a tutta larghezza, titolo bianco, guide Academy corrette.

## 0.3.0
- Pattern "Home Betnero" a blocchi.

## 0.2.x
- Blocchi Tabella casino, Tabella scommesse e Toplist compatta con filtri.

## 0.1.x
- Base del tema: header, footer, template articolo, archivi, ricerca, 404.
