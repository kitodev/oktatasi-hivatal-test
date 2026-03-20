<script setup lang="ts">
import { computed, ref } from 'vue'

type ProgramId = 'elte-ik-pti' | 'ppke-btk-anglisztika'

type ProgramPayload = {
  egyetem: string
  kar: string
  szak: string
}

type UiExamResult = {
  id: number
  nev: string
  tipus: 'közép' | 'emelt'
  eredmeny: number | null
}

type UiExtraPoint = {
  id: number
  kategoria: 'Nyelvvizsga'
  tipus: 'B2' | 'C1'
  nyelv: string
}

type AdmissionPayload = {
  'valasztott-szak': ProgramPayload
  'erettsegi-eredmenyek': Array<{
    nev: string
    tipus: string
    eredmeny: string
  }>
  tobbletpontok: Array<{
    kategoria: string
    tipus: string
    nyelv: string
  }>
}

type AdmissionResponse = {
  alappont: number
  tobbletpont: number
  osszpont: number
}

const apiBaseUrl = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000'

const subjectOptions = [
  'magyar nyelv és irodalom',
  'történelem',
  'matematika',
  'angol',
  'angol nyelv',
  'informatika',
  'fizika',
  'biológia',
  'kémia',
  'francia',
  'német',
  'olasz',
  'orosz',
  'spanyol',
]

const languageOptions = ['angol', 'német', 'francia', 'olasz', 'orosz', 'spanyol']
const examLevelOptions = ['közép', 'emelt'] as const
const languageExamOptions = ['B2', 'C1'] as const

const programs: Record<ProgramId, ProgramPayload> = {
  'elte-ik-pti': {
    egyetem: 'ELTE',
    kar: 'IK',
    szak: 'Programtervező informatikus',
  },
  'ppke-btk-anglisztika': {
    egyetem: 'PPKE',
    kar: 'BTK',
    szak: 'Anglisztika',
  },
}

const selectedProgram = ref<ProgramId>('elte-ik-pti')
const examResults = ref<UiExamResult[]>([])
const extraPoints = ref<UiExtraPoint[]>([])
const loading = ref(false)
const score = ref<AdmissionResponse | null>(null)
const apiError = ref('')

let examIdCounter = 0
let extraIdCounter = 0

const programSummary = computed(() => {
  const current = programs[selectedProgram.value]
  return `${current.egyetem} ${current.kar} - ${current.szak}`
})

const isFormEmpty = computed(() => examResults.value.length === 0)
const normalizeLabel = (value: string) => value.trim().toLocaleLowerCase('hu-HU')

const canAddExamResult = computed(() => {
  const selected = new Set(
    examResults.value
      .map((item) => normalizeLabel(item.nev))
      .filter((value) => value !== ''),
  )

  return selected.size < subjectOptions.length
})

const canAddExtraPoint = computed(() => {
  const selected = new Set(
    extraPoints.value
      .map((item) => normalizeLabel(item.nyelv))
      .filter((value) => value !== ''),
  )

  return selected.size < languageOptions.length
})

const availableSubjectOptions = (rowId: number) => {
  const current = examResults.value.find((item) => item.id === rowId)
  const selectedByOthers = new Set(
    examResults.value
      .filter((item) => item.id !== rowId)
      .map((item) => normalizeLabel(item.nev))
      .filter((value) => value !== ''),
  )

  return subjectOptions.filter(
    (option) =>
      !selectedByOthers.has(normalizeLabel(option)) || normalizeLabel(option) === normalizeLabel(current?.nev ?? ''),
  )
}

const availableLanguageOptions = (rowId: number) => {
  const current = extraPoints.value.find((item) => item.id === rowId)
  const selectedByOthers = new Set(
    extraPoints.value
      .filter((item) => item.id !== rowId)
      .map((item) => normalizeLabel(item.nyelv))
      .filter((value) => value !== ''),
  )

  return languageOptions.filter(
    (option) =>
      !selectedByOthers.has(normalizeLabel(option)) || normalizeLabel(option) === normalizeLabel(current?.nyelv ?? ''),
  )
}

const addExamResult = () => {
  if (!canAddExamResult.value) {
    return
  }

  examResults.value.push({
    id: ++examIdCounter,
    nev: '',
    tipus: 'közép',
    eredmeny: null,
  })
}

const removeExamResult = (id: number) => {
  examResults.value = examResults.value.filter((item) => item.id !== id)
}

const addExtraPoint = () => {
  if (!canAddExtraPoint.value) {
    return
  }

  extraPoints.value.push({
    id: ++extraIdCounter,
    kategoria: 'Nyelvvizsga',
    tipus: 'B2',
    nyelv: '',
  })
}

const removeExtraPoint = (id: number) => {
  extraPoints.value = extraPoints.value.filter((item) => item.id !== id)
}

const clampExamResult = (exam: UiExamResult) => {
  if (exam.eredmeny === null || Number.isNaN(exam.eredmeny)) {
    exam.eredmeny = null
    return
  }

  if (exam.eredmeny > 100) {
    exam.eredmeny = 100
    return
  }

  if (exam.eredmeny < 1) {
    exam.eredmeny = 1
  }
}

const toNumber = (value: string) => Number.parseInt(value.replace('%', ''), 10)

const applySample = (payload: AdmissionPayload) => {
  selectedProgram.value = Object.entries(programs).find(
    ([, value]) =>
      value.egyetem === payload['valasztott-szak'].egyetem &&
      value.kar === payload['valasztott-szak'].kar &&
      value.szak === payload['valasztott-szak'].szak,
  )?.[0] as ProgramId

  examResults.value = payload['erettsegi-eredmenyek'].map((item) => ({
    id: ++examIdCounter,
    nev: item.nev,
    tipus: item.tipus as 'közép' | 'emelt',
    eredmeny: toNumber(item.eredmeny),
  }))

  extraPoints.value = payload.tobbletpontok.map((item) => ({
    id: ++extraIdCounter,
    kategoria: 'Nyelvvizsga',
    tipus: item.tipus as 'B2' | 'C1',
    nyelv: item.nyelv,
  }))

  score.value = null
  apiError.value = ''
}

const loadSample470 = () => {
  applySample({
    'valasztott-szak': programs['elte-ik-pti'],
    'erettsegi-eredmenyek': [
      { nev: 'magyar nyelv és irodalom', tipus: 'közép', eredmeny: '70%' },
      { nev: 'történelem', tipus: 'közép', eredmeny: '80%' },
      { nev: 'matematika', tipus: 'emelt', eredmeny: '90%' },
      { nev: 'angol nyelv', tipus: 'közép', eredmeny: '94%' },
      { nev: 'informatika', tipus: 'közép', eredmeny: '95%' },
    ],
    tobbletpontok: [
      { kategoria: 'Nyelvvizsga', tipus: 'B2', nyelv: 'angol' },
      { kategoria: 'Nyelvvizsga', tipus: 'C1', nyelv: 'német' },
    ],
  })
}

const loadSample476 = () => {
  applySample({
    'valasztott-szak': programs['elte-ik-pti'],
    'erettsegi-eredmenyek': [
      { nev: 'magyar nyelv és irodalom', tipus: 'közép', eredmeny: '70%' },
      { nev: 'történelem', tipus: 'közép', eredmeny: '80%' },
      { nev: 'matematika', tipus: 'emelt', eredmeny: '90%' },
      { nev: 'angol nyelv', tipus: 'közép', eredmeny: '94%' },
      { nev: 'informatika', tipus: 'közép', eredmeny: '95%' },
      { nev: 'fizika', tipus: 'közép', eredmeny: '98%' },
    ],
    tobbletpontok: [
      { kategoria: 'Nyelvvizsga', tipus: 'B2', nyelv: 'angol' },
      { kategoria: 'Nyelvvizsga', tipus: 'C1', nyelv: 'német' },
    ],
  })
}

const createPayload = (): AdmissionPayload | null => {
  const normalizedExamResults = examResults.value
    .filter((item) => item.nev.trim() !== '' && item.eredmeny !== null)
    .map((item) => ({
      nev: item.nev.trim(),
      tipus: item.tipus,
      eredmeny: `${item.eredmeny}%`,
    }))

  if (normalizedExamResults.length === 0) {
    apiError.value = 'Adj meg legalább egy érettségi eredményt.'
    return null
  }

  const invalidResult = normalizedExamResults.find((item) => {
    const numericValue = Number.parseInt(item.eredmeny.replace('%', ''), 10)
    return Number.isNaN(numericValue) || numericValue < 1 || numericValue > 100
  })

  if (invalidResult) {
    apiError.value = 'Az érettségi százalékoknak 1 és 100 között kell lenniük.'
    return null
  }

  const subjectNames = normalizedExamResults.map((item) => normalizeLabel(item.nev))
  if (new Set(subjectNames).size !== subjectNames.length) {
    apiError.value = 'Egy tantárgy csak egyszer szerepelhet.'
    return null
  }

  const normalizedExtraPoints = extraPoints.value
    .filter((item) => item.nyelv.trim() !== '')
    .map((item) => ({
      kategoria: item.kategoria,
      tipus: item.tipus,
      nyelv: item.nyelv.trim(),
    }))

  const languageNames = normalizedExtraPoints.map((item) => normalizeLabel(item.nyelv))
  if (new Set(languageNames).size !== languageNames.length) {
    apiError.value = 'Egy nyelv csak egyszer szerepelhet a nyelvvizsgáknál.'
    return null
  }

  return {
    'valasztott-szak': programs[selectedProgram.value],
    'erettsegi-eredmenyek': normalizedExamResults,
    tobbletpontok: normalizedExtraPoints,
  }
}

const calculateScore = async () => {
  const payload = createPayload()
  if (!payload) {
    score.value = null
    return
  }

  loading.value = true
  score.value = null
  apiError.value = ''

  try {
    const response = await fetch(`${apiBaseUrl}/api/admission-score`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(payload),
    })

    const data = (await response.json()) as AdmissionResponse | { error: string }

    if (!response.ok) {
      apiError.value = 'error' in data ? data.error : `Szerver hiba: ${response.status}`
      return
    }

    score.value = data as AdmissionResponse
  } catch (error) {
    apiError.value = error instanceof Error ? error.message : 'Ismeretlen hiba történt.'
  } finally {
    loading.value = false
  }
}

loadSample470()
</script>

<template>
  <div class="home-page">
    <v-row class="mb-4">
      <v-col cols="12">
        <v-sheet rounded="xl" class="hero pa-6 pa-md-8">
          <div class="d-flex flex-column flex-md-row align-md-center justify-space-between ga-4">
            <div>
              <p class="text-overline text-white mb-1 ">Felvételi Pontszámító</p>
              <h1 class="text-h4 text-md-h3 font-weight-bold text-white mb-2">
                Gyors pontszámítás neked!
              </h1>
              <p class="text-body-1 text-white opacity-90 mb-0">
                Add meg az érettségi adatokat, és azonnal számoljuk az alappontot és többletpontot.
              </p>
            </div>
            <v-chip color="white" variant="elevated" class="font-weight-medium px-4">
              API: {{ apiBaseUrl }}
            </v-chip>
          </div>
        </v-sheet>
      </v-col>
    </v-row>

    <v-row>
      <v-col cols="12" lg="8">
        <v-card rounded="xl" elevation="0" class="panel-card">
          <v-card-title class="d-flex flex-wrap align-center justify-space-between ga-2 py-4">
            <span class="text-h6">Jelentkező adatai</span>
            <div class="d-flex ga-2">
              <v-btn size="small" color="indigo" variant="tonal" rounded="pill" @click="loadSample470">
                Minta: 470
              </v-btn>
              <v-btn size="small" color="deep-purple" variant="tonal" rounded="pill" @click="loadSample476">
                Minta: 476
              </v-btn>
            </div>
          </v-card-title>
          <v-divider />
          <v-card-text class="pa-2 pa-md-4">
            <v-row class="mb-2">
              <v-col cols="12">
                <v-select
                  v-model="selectedProgram"
                  :items="[
                    { title: 'ELTE IK - Programtervező informatikus', value: 'elte-ik-pti' },
                    { title: 'PPKE BTK - Anglisztika', value: 'ppke-btk-anglisztika' },
                  ]"
                  item-title="title"
                  item-value="value"
                  label="Választott szak"
                  variant="outlined"
                  density="comfortable"
                  class="field-control"
                />
              </v-col>
            </v-row>

            <div class="d-flex align-center justify-space-between py-3">
              <h3 class="text-subtitle-1 font-weight-bold">Érettségi eredmények</h3>
              <v-btn
                size="small"
                prepend-icon="mdi-plus"
                color="primary"
                variant="elevated"
                rounded="pill"
                :disabled="!canAddExamResult"
                @click="addExamResult"
              >
                Új tárgy
              </v-btn>
            </div>

            <v-row
              v-for="exam in examResults"
              :key="exam.id"
              class="align-center mb-3 exam-row"
            >
              <v-col cols="12" md="6">
                <v-select
                  v-model="exam.nev"
                  :items="availableSubjectOptions(exam.id)"
                  label="Tantárgy"
                  variant="outlined"
                  density="comfortable"
                  hide-details
                  class="field-control"
                />
              </v-col>
              <v-col cols="6" md="3">
                <v-select
                  v-model="exam.tipus"
                  :items="examLevelOptions"
                  label="Szint"
                  variant="outlined"
                  density="comfortable"
                  hide-details
                  class="field-control"
                />
              </v-col>
              <v-col cols="4" md="2">
                <v-text-field
                  v-model.number="exam.eredmeny"
                  type="number"
                  min="1"
                  max="100"
                  @update:model-value="clampExamResult(exam)"
                  label="%"
                  variant="outlined"
                  density="comfortable"
                  hide-details
                  class="field-control"
                />
              </v-col>
              <v-col cols="2" md="1" class="d-flex justify-end">
                <v-btn
                  icon="mdi-delete-outline"
                  color="error"
                  variant="text"
                  @click="removeExamResult(exam.id)"
                />
              </v-col>
            </v-row>

            <v-divider class="my-5" />

            <div class="d-flex align-center justify-space-between py-3">
              <h3 class="text-subtitle-1 font-weight-bold">Többletpontok (nyelvvizsga)</h3>
              <v-btn
                size="small"
                prepend-icon="mdi-plus"
                color="primary"
                variant="elevated"
                rounded="pill"
                :disabled="!canAddExtraPoint"
                @click="addExtraPoint"
              >
                Új nyelvvizsga
              </v-btn>
            </div>

            <v-row
              v-for="extra in extraPoints"
              :key="extra.id"
              class="align-center mb-3 exam-row"
            >
              <v-col cols="12" md="5">
                <v-select
                  v-model="extra.nyelv"
                  :items="availableLanguageOptions(extra.id)"
                  label="Nyelv"
                  variant="outlined"
                  density="comfortable"
                  hide-details
                  class="field-control"
                />
              </v-col>
              <v-col cols="8" md="6">
                <v-select
                  v-model="extra.tipus"
                  :items="languageExamOptions"
                  label="Szint"
                  variant="outlined"
                  density="comfortable"
                  hide-details
                  class="field-control"
                />
              </v-col>
              <v-col cols="4" md="1" class="d-flex justify-end">
                <v-btn
                  icon="mdi-delete-outline"
                  color="error"
                  variant="text"
                  @click="removeExtraPoint(extra.id)"
                />
              </v-col>
            </v-row>

            <v-alert v-if="apiError" type="error" variant="tonal" class="mt-5">
              {{ apiError }}
            </v-alert>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" lg="4">
        <v-card rounded="xl" elevation="0" class="sticky-card result-card">
          <v-card-title class="py-4 text-h6">Eredmény</v-card-title>
          <v-divider />
          <v-card-text class="pa-4 pa-md-6">
            <v-sheet rounded="lg" color="grey-lighten-4" class="pa-4 mb-4 overview-box">
              <p class="text-caption text-medium-emphasis mb-1">Választott szak</p>
              <p class="text-body-1 font-weight-medium mb-0">{{ programSummary }}</p>
            </v-sheet>

            <div class="calc-btn-wrap">
              <v-btn
                block
                size="large"
                color="primary"
                variant="elevated"
                rounded="xl"
                class="calc-btn"
                prepend-icon="mdi-calculator-variant-outline"
                :disabled="isFormEmpty"
                :loading="loading"
                @click="calculateScore"
              >
                Pontszámítás
              </v-btn>
            </div>

            <v-sheet v-if="score" rounded="lg" color="success-lighten-5" class="pa-4 mt-4 result-box">
              <div class="d-flex align-center justify-space-between mb-2">
                <span class="text-body-2">Alappont</span>
                <strong>{{ score.alappont }}</strong>
              </div>
              <div class="d-flex align-center justify-space-between mb-2">
                <span class="text-body-2">Többletpont</span>
                <strong>{{ score.tobbletpont }}</strong>
              </div>
              <v-divider class="my-3" />
              <div class="d-flex align-center justify-space-between">
                <span class="text-body-1 font-weight-bold">Összpontszám</span>
                <span class="text-h5 font-weight-bold text-primary">{{ score.osszpont }}</span>
              </div>
            </v-sheet>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<style scoped>
.home-page {
  max-width: 1280px;
  margin: 0 auto;
  }

.hero {
  background:
    radial-gradient(circle at 85% 15%, rgb(255 255 255 / 26%) 0%, rgb(255 255 255 / 0%) 28%),
    linear-gradient(135deg, rgb(15 23 42 / 100%) 0%, rgb(30 64 175 / 100%) 52%, rgb(147 51 234 / 100%) 100%);
}

.sticky-card {
  position: sticky;
  top: 96px;
}

.panel-card,
.result-card {
  border: 1px solid rgb(148 163 184 / 20%);
  box-shadow:
    0 12px 34px rgb(15 23 42 / 10%),
    0 2px 8px rgb(15 23 42 / 6%);
}

.exam-row {
  margin-bottom: 6px;
  padding: 8px 8px;
  border-radius: 14px;
  background: rgb(248 250 252 / 88%);
}

.overview-box,
.result-box {
  box-shadow: inset 0 0 0 1px rgb(15 23 42 / 5%);
}

.calc-btn {
  letter-spacing: 0.2px;
  font-weight: 600;
  box-shadow: 0 10px 24px rgb(37 99 235 / 26%);
}

.calc-btn-wrap {
  padding-top: 10px;
}

:deep(.field-control .v-field) {
  border-radius: 14px;
  box-shadow: 0 1px 0 rgb(15 23 42 / 4%);
}

@media (max-width: 1279px) {
  .sticky-card {
    position: static;
  }
}
</style>
