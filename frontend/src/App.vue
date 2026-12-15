<script setup>
import { computed, onMounted, ref } from 'vue';
import Message from 'primevue/message';
import ExcelFilterPanel from './components/ExcelFilterPanel.vue';
import EquiposTable from './components/EquiposTable.vue';
import { fetchEquipos, validarEquipos } from './services/equiposApi';
import { matchesAnyCodigo, parseCodigosInput } from './utils/codigosParser';

const equipos = ref([]);
const loadingEquipos = ref(false);
const loadingValidation = ref(false);
const loadError = ref('');
const apiError = ref('');

const rawCodigos = ref('');
const activePastedCodigos = ref([]);
const validationResult = ref(null);
const resetSignal = ref(0);
const visibleCount = ref(0);

const equiposFiltradosPorExcel = computed(() => {
  if (activePastedCodigos.value.length === 0) {
    return equipos.value;
  }

  return equipos.value.filter((equipo) =>
    matchesAnyCodigo(equipo.codigo, activePastedCodigos.value)
  );
});

const totalEquipos = computed(() => equipos.value.length);
const totalAlquilados = computed(
  () => equipos.value.filter((e) => e.estado === 'Alquilado').length
);
const totalDisponibles = computed(
  () => equipos.value.filter((e) => e.estado === 'Disponible').length
);

async function cargarEquipos() {
  loadingEquipos.value = true;
  loadError.value = '';
  try {
    const data = await fetchEquipos();
    equipos.value = Array.isArray(data) ? data : [];
    visibleCount.value = equipos.value.length;
  } catch (error) {
    loadError.value =
      error?.response?.data?.message ||
      'No se pudo cargar el listado de equipos desde la API Laravel.';
  } finally {
    loadingEquipos.value = false;
  }
}

async function filtrarPorCodigosPegados() {
  const codigos = parseCodigosInput(rawCodigos.value);
  if (codigos.length === 0) {
    return;
  }

  loadingValidation.value = true;
  apiError.value = '';

  try {
    const result = await validarEquipos(codigos);
    validationResult.value = {
      encontrados: Array.isArray(result?.encontrados) ? result.encontrados : [],
      no_encontrados: Array.isArray(result?.no_encontrados) ? result.no_encontrados : [],
    };
    activePastedCodigos.value = codigos;
    visibleCount.value = equiposFiltradosPorExcel.value.length;
  } catch (error) {
    apiError.value =
      error?.response?.data?.message ||
      'Error al validar los códigos con POST /api/validar-equipos.';
  } finally {
    loadingValidation.value = false;
  }
}

function pegarEjemplo() {
  rawCodigos.value = ['EQ001', 'EQ-A12', 'EQ999', 'LP-101', 'EQ-INEXISTENTE'].join('\n');
}

function limpiarTodo() {
  rawCodigos.value = '';
  activePastedCodigos.value = [];
  validationResult.value = null;
  apiError.value = '';
  resetSignal.value += 1;
  visibleCount.value = equipos.value.length;
}

onMounted(cargarEquipos);
</script>

<template>
  <div class="app-shell">
    <header class="app-header">
      <div class="header-inner">
        <div class="brand-row">
          <div class="brand-badge" aria-hidden="true">
            <i class="pi pi-desktop"></i>
          </div>
          <div>
            <h1 class="header-title">Leasein | Gestión y Validación de Equipos</h1>
            <p class="header-subtitle">
              Verificación de activos tecnológicos contra inventario PostgreSQL + filtrado por lotes
            </p>
          </div>
        </div>

        <span class="header-pill">
          <i class="pi pi-database" aria-hidden="true"></i>
          Laravel API + Vue 3 + PrimeVue
        </span>
      </div>
    </header>

    <main class="app-main">
      <section class="metrics-grid" aria-label="Resumen del inventario">
        <article class="metric-card">
          <div>
            <div class="metric-label">Total equipos</div>
            <div class="metric-value">{{ totalEquipos }}</div>
          </div>
          <div class="metric-icon" aria-hidden="true">
            <i class="pi pi-box"></i>
          </div>
        </article>

        <article class="metric-card">
          <div>
            <div class="metric-label">Alquilados</div>
            <div class="metric-value">{{ totalAlquilados }}</div>
          </div>
          <div class="metric-icon metric-icon--blue" aria-hidden="true">
            <i class="pi pi-briefcase"></i>
          </div>
        </article>

        <article class="metric-card">
          <div>
            <div class="metric-label">Disponibles</div>
            <div class="metric-value">{{ totalDisponibles }}</div>
          </div>
          <div class="metric-icon metric-icon--teal" aria-hidden="true">
            <i class="pi pi-check-circle"></i>
          </div>
        </article>

        <article class="metric-card">
          <div>
            <div class="metric-label">Mostrando ahora</div>
            <div class="metric-value">{{ visibleCount }}</div>
          </div>
          <div class="metric-icon metric-icon--amber" aria-hidden="true">
            <i class="pi pi-filter"></i>
          </div>
        </article>
      </section>

      <Message v-if="loadError" severity="error" :closable="false">
        {{ loadError }}
      </Message>

      <ExcelFilterPanel
        v-model="rawCodigos"
        :loading="loadingValidation"
        :validationResult="validationResult"
        :apiError="apiError"
        :hasActiveFilter="activePastedCodigos.length > 0"
        @filtrar="filtrarPorCodigosPegados"
        @limpiar="limpiarTodo"
        @pegar-ejemplo="pegarEjemplo"
      />

      <EquiposTable
        :equipos="equiposFiltradosPorExcel"
        :totalBaseCount="equipos.length"
        :loading="loadingEquipos"
        :resetSignal="resetSignal"
        @limpiar-todo="limpiarTodo"
        @update:visible-count="visibleCount = $event"
      />
    </main>
  </div>
</template>
