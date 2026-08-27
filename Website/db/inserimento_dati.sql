-- Inserimento dati
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- Tabella `tags`

INSERT INTO `tags` (`idTag`, `nomeTag`) VALUES
(1, 'Aula'),
(2, 'Biblioteca'),
(3, 'Mensa'),
(4, 'Corridoio'),
(5, 'Parcheggio'),
(6, 'Laboratorio');

ALTER TABLE `tags`
  MODIFY `idTag` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- Tabella `autori`

INSERT INTO `autori` (`idAutore`, `username`, `password`, `nome`, `isAdmin`) VALUES
(1, 'marco.ferrari@studio.unibo.it',   'password', 'Marco Ferrari',   0),
(2, 'sara.ricci@studio.unibo.it',      'password', 'Sara Ricci',      0),
(3, 'luca.moretti@studio.unibo.it',    'password', 'Luca Moretti',    0),
(4, 'giulia.esposito@studio.unibo.it', 'password', 'Giulia Esposito', 0),
(5, 'andrea.greco@studio.unibo.it',    'password', 'Andrea Greco',    0),
(6, 'admin@studio.unibo.it',           'admin1',   'Admin',           1);

ALTER TABLE `autori`
  MODIFY `idAutore` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- Tabella `posts`

INSERT INTO `posts` (`idPost`, `titoloPost`, `testoPost`, `dataPost`, `autore`, `tag`, `soddisfatta`) VALUES
(1,
  'Ragazza con la sciarpa rossa in aula A1',
  'Stamattina durante la lezione di Analisi eri seduta due file davanti a me. Avevi la sciarpa rossa e stavi prendendo appunti su un quaderno verde. Ti sei girata a chiedere una penna al tuo vicino e hai sorriso. Non ho avuto il coraggio di parlarti. Spero tu veda questo.',
  '2024-10-03',
  1, 1, FALSE),

(2,
  'Ragazzo con le cuffie in biblioteca',
  'Ogni martedì pomeriggio sei sempre al secondo piano, vicino alla finestra. Hai sempre le cuffie e un thermos del caffè. Una volta mi hai tenuto la porta e hai detto "prego" con un sorriso enorme. Vorrei conoscerti ma non voglio disturbarti mentre studi.',
  '2024-10-07',
  2, 2, TRUE),

(3,
  'Chi era alla mensa ieri a pranzo?',
  'Eravamo in fila alla mensa intorno alle 13:00. Stavi parlando con una tua amica di un esame di Storia dell''Arte. Indossavi una felpa blu con il logo dell''università. Quando siamo arrivati alla cassa ti è caduto il vassoio e ho cercato di aiutarti. Sei sparita prima che potessi chiederti il nome.',
  '2024-10-09',
  3, 3, FALSE),

(4,
  'Tipo alto con zaino giallo in corridoio',
  'Ti vedo sempre tra una lezione e l''altra nel corridoio del secondo piano di ingegneria. Hai uno zaino giallo brillante impossibile da non notare. Ridi sempre con i tuoi amici in modo contagioso. Non siamo dello stesso corso ma spero di incrociarti ancora.',
  '2024-10-12',
  4, 4, FALSE),

(5,
  'Ragazza con la bici rossa nel parcheggio',
  'Ogni mattina parcheggi la tua bici rossa vicino all''ingresso principale. Una settimana fa avevi la ruota a terra e stavi cercando di sistemare tutto da sola. Mi sono fermato ad aiutarti ma eravamo entrambi in ritardo per la lezione. Non ho fatto in tempo a presentarmi.',
  '2024-10-15',
  1, 5, FALSE),

(6,
  'Spotted in laboratorio di informatica',
  'Ieri pomeriggio nel lab di informatica al terzo piano stavi lavorando su un progetto con React. Ti ho chiesto aiuto per un errore stupido e sei stato gentilissimo, ci hai messo dieci minuti a spiegarmelo. Non so il tuo nome ma vorrei offrirti un caffè.',
  '2024-10-18',
  2, 6, FALSE);

ALTER TABLE `posts`
  MODIFY `idPost` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- Tabella `risposte`

INSERT INTO `risposte` (`idRisposta`, `testoRisposta`, `dataRisposta`, `post`, `autore`) VALUES
-- Risposte al post 1 (ragazza sciarpa rossa)
(1,  'Credo di sapere di chi parli, è sempre in prima fila durante Analisi!',                     '2024-10-03 11:20:00', 1, 2),
(2,  'Anche io l''ho notata, è del mio stesso corso. Vuoi che le passi il messaggio?',            '2024-10-03 14:45:00', 1, 3),
(3,  'Sono io! Mandami un messaggio su Instagram.',                                               '2024-10-04 09:00:00', 1, 4),

-- Risposte al post 2 (ragazzo cuffie biblioteca)
(4,  'Sono io quello con le cuffie! Non sapevo di essere cosi riconoscibile ahah.',               '2024-10-07 18:30:00', 2, 5),
(5,  'Che storia dolce, spero vi troviate!',                                                      '2024-10-08 10:15:00', 2, 1),

-- Risposte al post 3 (mensa vassoio)
(6,  'Penso di conoscere la ragazza di cui parli, studia con me a Storia dell''Arte.',            '2024-10-09 15:00:00', 3, 4),
(7,  'Sono io quella del vassoio! Mi dispiace essere sparita, ero in ritardo per una lezione.',   '2024-10-10 08:45:00', 3, 2),
(8,  'Come mai non le scrivi direttamente su Instagram?',                                         '2024-10-10 12:30:00', 3, 1),

-- Risposte al post 4 (zaino giallo corridoio)
(9,  'Lo zaino giallo è inconfondibile, lo vedo ogni giorno anch''io!',                           '2024-10-12 16:00:00', 4, 3),
(10, 'Sono io con lo zaino giallo! Sono al terzo anno di ingegneria gestionale.',                 '2024-10-13 09:20:00', 4, 5),

-- Risposte al post 5 (bici rossa parcheggio)
(11, 'Che peccato, sembrava un momento perfetto per conoscersi!',                                 '2024-10-15 13:10:00', 5, 2),
(12, 'La ragazza con la bici rossa è della mia facolta, posso farvi conoscere se volete.',        '2024-10-16 10:00:00', 5, 3),

-- Risposte al post 6 (laboratorio informatica)
(13, 'Il lab di informatica è pieno di persone gentili, è sempre una bella atmosfera.',           '2024-10-18 17:00:00', 6, 4),
(14, 'Sono io quello di React! Non sapevo di aver fatto colpo ahah. Scrivimi pure su Instagram.', '2024-10-19 09:30:00', 6, 1);

ALTER TABLE `risposte`
  MODIFY `idRisposta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
