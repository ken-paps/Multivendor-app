import ProductItem from '@/Components/App/ProductItem'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import { Head } from '@inertiajs/react'

export default function Profile({ vendor, products }) {
  return (
    <AuthenticatedLayout>
      <Head title={vendor.store_name + ' profile'} />

      <div className="hero min-h-[300px]" style={{ backgroundImage: 'url(/images/blog-post-1.jpg)' }}>
        <div className="hero-overlay bg-opacity-60"></div>
        <div className="hero-content text-neutral-content text-center">
          <div className="max-w-md">
            <h1 className="mb-5 text-5xl font-bold">{vendor.store_name}</h1>
          </div>
        </div>
      </div>

      <div className='container mx-auto'>
        <div className='grid gris-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3 p-8'>
          {products.data.map(product => (
            <ProductItem product={product} key={product.id} />
          ))}
        </div>
      </div>
    </AuthenticatedLayout>
  )
}
