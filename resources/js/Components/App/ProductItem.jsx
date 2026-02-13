import { Link } from '@inertiajs/react'
import CurrencyFormatter from '../Core/CurrencyFormatter'

export default function ProductItem({ product }) {
  return (
    <div className="dark:bg-gray-800 bg-gray-300 rounded-2xl w-full">
      <Link href={route('product.show', product.slug)}>
        <figure className="w-full">
          <img src={`/${product.images[0]}`} alt={product.title} className="rounded-t-2xl w-full h-80 object-contain bg-white border" />
        </figure>
      </Link>
      <div className="p-8">
        <h2 className="text-xl mb-3 dark:text-gray-100 text-gray-900">{product.title}</h2>
        <p className="mb-4 dark:text-gray-300 text-gray-800">
          by{' '}
          <Link href={route('vendor.profile', product.user.store_name)} className="hover:underline hover:text-indigo-500">
            {product.user.name}
          </Link>
          &nbsp; in{' '}
          <Link href={route('product.department', product.department.name)} className="hover:underline hover:text-indigo-500">
            {product.department.name}
          </Link>
        </p>

        <div className=" mt-3 flex items-center justify-between">
          <Link href={route('product.show', product.slug)} className="bg-indigo-600 hover:bg-indigo-500 text-white rounded-md px-4 py-2">
            View product
          </Link>
          <span className="text-2xl dark:text-gray-100 text-gray-800">
            <CurrencyFormatter amount={product.price} />
          </span>
        </div>
      </div>
    </div>
  )
}
