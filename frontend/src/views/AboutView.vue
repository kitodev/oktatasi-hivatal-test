<template>
  <v-card rounded="xl" elevation="2">
    <v-card-title class="text-h5">Rendszer használata</v-card-title>
    <v-card-text>
      <p class="mb-4">
        Ez a felület a felvételi pontszámok gyors kiszámítására szolgál. A háttérben a backend API
        számolja az alappontot és a többletpontot a megadott szabályok alapján.
      </p>

      <h3 class="text-subtitle-1 font-weight-bold mb-2">Lépések</h3>
      <ol class="pl-5 mb-4">
        <li class="mb-2">Válaszd ki a szakot (ELTE IK vagy PPKE BTK).</li>
        <li class="mb-2">
          Add hozzá az érettségi tantárgyakat az <strong>Új tárgy</strong> gombbal, és töltsd ki a
          tárgy nevét, szintjét, valamint az eredményt.
        </li>
        <li class="mb-2">
          Add meg a nyelvvizsgákat az <strong>Új nyelvvizsga</strong> gombbal (nyelv + B2/C1).
        </li>
        <li>Kattints a <strong>Pontszámítás</strong> gombra.</li>
      </ol>

      <h3 class="text-subtitle-1 font-weight-bold mb-2">Fontos szabályok</h3>
      <ul class="pl-5 mb-4">
        <li class="mb-1">Egy tantárgy csak egyszer szerepelhet.</li>
        <li class="mb-1">Egy nyelv csak egyszer szerepelhet a nyelvvizsgáknál.</li>
        <li class="mb-1">A százalékos eredmény 1 és 100 között adható meg.</li>
        <li class="mb-1">
          Az <strong>Új tárgy</strong> és <strong>Új nyelvvizsga</strong> gomb automatikusan letilt,
          ha már nincs több választható opció.
        </li>
      </ul>

      <h3 class="text-subtitle-1 font-weight-bold mb-2">Kimenet</h3>
      <p class="mb-2">
        A rendszer külön mutatja:
      </p>
      <ul class="pl-5 mb-0">
        <li>Alappont</li>
        <li>Többletpont</li>
        <li>Összpontszám</li>
      </ul>
    </v-card-text>
  </v-card>
</template>
