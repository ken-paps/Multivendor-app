import ProductItem from '@/Components/App/ProductItem'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import { Head } from '@inertiajs/react'

export default function Index({ department, products }) {
  return (
    <AuthenticatedLayout>
      <Head title={department.name} />

      <div className="hero dark:bg-gray-800 bg-gray-200 min-h-[120px]">
        <div className="hero-content text-center">
          <div className="max-w-lg">
            <h1 className="text-4xl font-bold">{department.name}</h1>
          </div>
        </div>
      </div>

      {products.data.length === 0 && <div className="py-16 px-8 text-center dark:text-gray-300 text-gray-800 text-2xl">No products found</div>}

      <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3 p-8">
        {products.data.map((product) => (
          <ProductItem product={product} key={product.id} />
        ))}
      </div>
    </AuthenticatedLayout>
  )
}
