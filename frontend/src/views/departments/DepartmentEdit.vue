<template>
  <div class="department-edit">
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Editar Departamento</h1>
        
        <form @submit.prevent="updateDepartment" class="space-y-6">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nome</label>
            <input
              v-model="form.name"
              type="text"
              id="name"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              required
            />
          </div>

          <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Descrição</label>
            <textarea
              v-model="form.description"
              id="description"
              rows="3"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
            ></textarea>
          </div>

          <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select
              v-model="form.status"
              id="status"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
            >
              <option value="Ativo">Ativo</option>
              <option value="Inativo">Inativo</option>
            </select>
          </div>

          <div class="flex justify-end space-x-3">
            <router-link
              :to="`/departments/${id}`"
              class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Cancelar
            </router-link>
            <button
              type="submit"
              class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Salvar Alterações
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

export default {
  name: 'DepartmentEdit',
  props: {
    id: {
      type: String,
      required: true
    }
  },
  setup(props) {
    const router = useRouter()
    
    const form = ref({
      name: '',
      description: '',
      status: 'Ativo'
    })

    const updateDepartment = () => {
      // Simular atualização - substituir por chamada de API
      console.log('Atualizando departamento:', form.value)
      router.push(`/departments/${props.id}`)
    }

    onMounted(() => {
      // Mock data - substituir por chamada de API
      form.value = {
        name: 'Recursos Humanos',
        description: 'Departamento responsável pela gestão de pessoas e processos relacionados aos recursos humanos da empresa',
        status: 'Ativo'
      }
    })

    return {
      form,
      updateDepartment
    }
  }
}
</script>
