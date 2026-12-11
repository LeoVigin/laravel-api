<template>
  <MusicLayout>
    <template #title>
      Mes clés API
    </template>

    <template #content>
      <div class="p-6">
        <!-- Formulaire de création -->
        <form @submit.prevent="create">
          <input v-model="form.name" placeholder="Nom de la clé" />
          <p v-if="form.errors.name">{{ form.errors.name }}</p>
          <button :disabled="form.processing">Créer</button>
        </form>

        <!-- Liste -->
        <p v-if="apiKeys.length === 0">Aucune clé pour le moment.</p>

        <div v-for="k in apiKeys" :key="k.id">
          <template v-if="editing === k.id">
            <input v-model="newName" />
            <button @click="save(k)">Enregistrer</button>
            <button @click="editing = null">Annuler</button>
          </template>
          <template v-else>
            <strong>{{ k.name }}</strong>
            <code>{{ k.key }}</code>
            <button @click="startEdit(k)">Modifier</button>
            <button @click="remove(k)">Supprimer</button>
          </template>
        </div>
      </div>
    </template>
  </MusicLayout>
</template>

<script setup>
  import { ref } from 'vue'
  import { useForm, router } from '@inertiajs/vue3'
  import MusicLayout from '@/Layouts/MusicLayout.vue';

  defineProps({ apiKeys: Array })        // reçu du controller (index)

  // Création
  const form = useForm({ name: '' })
  function create() {
    form.post(route('api-keys.store'), {
      onSuccess: () => form.reset(),     // vide le champ après la création
    })
  }

  // Modification
  const editing = ref(null)              // id de la clé en cours de modification
  const newName = ref('')
  function startEdit(k) { editing.value = k.id; newName.value = k.name }
  function save(k) {
    router.put(route('api-keys.update', k.id), { name: newName.value }, {
      onSuccess: () => { editing.value = null },
    })
  }

  // Suppression
  function remove(k) {
    router.delete(route('api-keys.destroy', k.id))
  }
</script>