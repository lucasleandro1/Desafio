<template>
  <div class="item-edit">
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Editar Item</h1>
        
        <form @submit.prevent="updateItem" class="space-y-6">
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

          <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
            <div>
              <label for="department" class="block text-sm font-medium text-gray-700">Departamento</label>
              <select
                v-model="form.department_id"
                id="department"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                required
              >
                <option value="1">Recursos Humanos</option>
                <option value="2">Tecnologia</option>
                <option value="3">Financeiro</option>
              </select>
            </div>

            <div>
              <label for="type" class="block text-sm font-medium text-gray-700">Tipo</label>
              <select
                v-model="form.type"
                id="type"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                required
              >
                <option value="Hardware">Hardware</option>
                <option value="Software">Software</option>
                <option value="Mobiliário">Mobiliário</option>
                <option value="Equipamento">Equipamento</option>
              </select>
            </div>

            <div>
              <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
              <select
                v-model="form.status"
                id="status"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              >
                <option value="Ativo">Ativo</option>
                <option value="Pendente">Pendente</option>
                <option value="Inativo">Inativo</option>
              </select>
            </div>
          </div>

          <div class="flex justify-end space-x-3">
            <router-link
              :to="`/items/${id}`"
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
  name: 'ItemEdit',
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
      department_id: '',
      type: '',
      status: 'Ativo'
    })

    const updateItem = () => {
      // Simular atualização - substituir por chamada de API
      console.log('Atualizando item:', form.value)
      router.push(`/items/${props.id}`)
    }

    onMounted(() => {
      // Mock data - substituir por chamada de API
      form.value = {
        name: 'Computador Dell',
        description: 'Notebook Dell Inspiron 15 com processador Intel i7, 16GB RAM, SSD 512GB',
        department_id: '2',
        type: 'Hardware',
        status: 'Ativo'
      }
    })

    return {
      form,
      updateItem
    }
  }
}
</script>
