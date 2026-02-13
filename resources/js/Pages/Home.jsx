import HeroSection from '@/Components/App/HeroSection'
import ProductItem from '@/Components/App/ProductItem'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import { Head, Link } from '@inertiajs/react'

export default function Home({ products }) {
  return (
    <AuthenticatedLayout>
      <Head title="Home" />
      <HeroSection/>
      <div className="dark:text-white grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3 p-8">
        {products.data.map((product) => (
          <ProductItem product={product} key={product.id} />
        ))}
      </div>
    </AuthenticatedLayout>
  )
}
