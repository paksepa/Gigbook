<?php
/** @var ?int $jahr @var list<int> $jahre @var array $werke @var bool $kompakt */
$euro = [Abrechnungen::class, 'euro'];
$filter = ['jahr' => $jahr ? (string)$jahr : null, 'ansicht' => $kompakt ? 'kompakt' : null];
$summeGesamt = array_sum(array_column($werke, 'summe'));
$postenGesamt = array_sum(array_map(static fn($w) => count($w['posten']), $werke));
?>
<div class="seitenkopf">
  <div>
    <h1>Werke in Live-Abrechnungen</h1>
    <p class="untertitel">Welche Werke in welcher Live-Abrechnung (U, E, M) stehen – als Nachweis, z. B. für einen Antrag auf Höhereinstufung.</p>
  </div>
</div>

<div class="knopfleiste nicht-drucken">
  <a class="knopf" href="<?= e(url('/abrechnungen/live/csv', $filter)) ?>">CSV für Excel<?= $kompakt ? ' (kompakt)' : '' ?></a>
  <button type="button" class="knopf" data-drucken>Drucken / PDF</button>
  <a class="knopf" href="<?= e(url('/abrechnungen' . ($jahr ? '/' . $jahr : ''))) ?>">Zur Übersicht</a>
</div>

<nav class="chips nicht-drucken" aria-label="Ansicht">
  <a class="chip<?= !$kompakt ? ' aktiv' : '' ?>" href="<?= e(url('/abrechnungen/live', ['ansicht' => null] + $filter)) ?>">Ausführlich</a>
  <a class="chip<?= $kompakt ? ' aktiv' : '' ?>" href="<?= e(url('/abrechnungen/live', ['ansicht' => 'kompakt'] + $filter)) ?>">Kompakt</a>
</nav>

<?php if (count($jahre) > 0): ?>
  <nav class="chips nicht-drucken" aria-label="Ausschüttungsjahr">
    <a class="chip<?= $jahr === null ? ' aktiv' : '' ?>" href="<?= e(url('/abrechnungen/live', ['jahr' => null] + $filter)) ?>">Alle Jahre</a>
    <?php foreach ($jahre as $j): ?>
      <a class="chip<?= $j === $jahr ? ' aktiv' : '' ?>" href="<?= e(url('/abrechnungen/live', ['jahr' => (string)$j] + $filter)) ?>"><?= $j ?></a>
    <?php endforeach ?>
  </nav>
<?php endif ?>

<?php if (!$werke): ?>
  <p class="leer">Keine Live-Abrechnungen<?= $jahr ? " für $jahr" : '' ?> vorhanden. Lade unter <a href="<?= e(url('/abrechnungen')) ?>">Abrechnung</a> die Dateien aus dem GEMA-Portal hoch, darunter die Detaildateien der Sparten U, E bzw. M.</p>
<?php else: ?>
  <p class="klein gedimmt"><?= count($werke) ?> Werk<?= count($werke) === 1 ? '' : 'e' ?> · <?= $postenGesamt ?> Posten<?= $jahr ? " · Ausschüttungen $jahr" : ' · alle Ausschüttungen' ?></p>

  <?php if ($kompakt): ?>
    <section class="karte">
      <ul class="liste kompakt live-kompakt">
        <?php foreach ($werke as $w): ?>
          <li class="zeile-betrag">
            <span>
              <?php if ($w['werk_id']): ?><a href="<?= e(url('/werke/' . $w['werk_id'])) ?>"><strong><?= e($w['titel']) ?></strong></a>
              <?php else: ?><strong><?= e($w['titel']) ?></strong><?php endif ?>
              <small class="gedimmt"><?= e(implode(' · ', array_filter([
                  (string)$w['werknummer'],
                  $w['auffuehrungen'] . ' Aufführung' . ($w['auffuehrungen'] === 1 ? '' : 'en'),
                  implode(', ', $w['sparten']),
                  'Abr. ' . implode(', ', $w['abrechnungsnummern']),
              ]))) ?></small>
            </span>
            <span class="betrag"><?= e($euro($w['summe'])) ?></span>
          </li>
        <?php endforeach ?>
        <li class="zeile-betrag summe-zeile"><span><strong>Summe</strong></span><span class="betrag"><?= e($euro($summeGesamt)) ?></span></li>
      </ul>
    </section>
  <?php else: ?>
  <?php foreach ($werke as $w): ?>
    <section class="karte live-werk"<?= $w['werknummer'] ? ' id="werk-' . e(preg_replace('/[^0-9-]/', '', $w['werknummer'])) . '"' : '' ?>>
      <h2 class="kopf-betrag">
        <span>
          <?php if ($w['werk_id']): ?><a href="<?= e(url('/werke/' . $w['werk_id'])) ?>"><?= e($w['titel']) ?></a><?php else: ?><?= e($w['titel']) ?><?php endif ?>
          <small class="gedimmt"><?= e((string)$w['werknummer']) ?></small>
        </span>
        <span><?= e($euro($w['summe'])) ?></span>
      </h2>
      <p class="klein gedimmt"><?= $w['abrechnungen'] ?> Abrechnung<?= $w['abrechnungen'] === 1 ? '' : 'en' ?> · <?= count($w['posten']) ?> Posten</p>
      <ul class="liste kompakt posten">
        <?php foreach ($w['posten'] as $p): ?>
          <li class="zeile-betrag">
            <span>
              <strong><?= $p['nutzung_von'] ? e(datum_de($p['nutzung_von'])) : 'ohne Datum' ?><?= $p['beschreibung'] ? ' · ' . e($p['beschreibung']) : '' ?></strong>
              <small class="gedimmt">
                <?= e($p['kuerzel']) ?> · Ausschüttung <?= e(datum_de($p['termin'])) ?> · Abrechnung <?= e($p['abrechnungsnummer']) ?><?= $p['anteil'] !== null && (float)$p['anteil'] < 100 ? ' · Anteil ' . number_format((float)$p['anteil'], 0, ',', '.') . ' %' : '' ?>
              </small>
            </span>
            <span class="betrag"><?= e($euro((float)$p['betrag'])) ?></span>
          </li>
        <?php endforeach ?>
      </ul>
    </section>
  <?php endforeach ?>
  <?php endif ?>
<?php endif ?>
