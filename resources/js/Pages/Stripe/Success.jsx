import CurrencyFormatter from '@/Components/Core/CurrencyFormatter'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import { CheckCircleIcon } from '@heroicons/react/24/outline'
import { Head, Link } from '@inertiajs/react'

export default function Success({ orders }) {
  return (
    <AuthenticatedLayout>
      <Head title="Payment was completed" />

      <div className="mx-auto py-8 px-4 max-w-[700px]">
        <div className="flex flex-col gap-2 items-center">
          <div className="text-6xl text-green-600">
            <CheckCircleIcon className="size-24" />
          </div>
          <div className="text-3xl">Payment was completed</div>
        </div>
        <div className="my-6 text-lg text-center">Thanks for your purchase. Your payment was completed successfully.</div>

        {orders.map((order) => (
          <div key={order.data.id} className="bg-white dark:bg-gray-800 rounded-lg p-6 mb-4">
            <h3 className="text-3xl mb-3">Order Summary</h3>
            <div className="flex justify-between mb-2 font-bold">
              <div className="dark:text-gray-300 text-gray-800">Seller</div>
              <div>
                <Link href={''} className="dark:hover:text-indigo-400 dark:text-gray-300 text-gray-800 hover:text-indigo-500">
                  {order.data.vendor_user.store_name}
                </Link>
              </div>
            </div>
            <div className="flex justify-between mb-2">
              <div className="dark:text-gray-300 text-gray-700">Order Number</div>
              <div>
                <Link href={''} className="dark:hover:text-indigo-400 hover:text-indigo-500">
                  #{order.data.id}
                </Link>
              </div>
            </div>
            <div className="flex justify-between mb-2">
              <div className="dark:text-gray-300 text-gray-700">Items</div>
              <div>{order.data.order_items.length}</div>
            </div>
            <div className="flex justify-between mb-2">
              <div className="dark:text-gray-300 text-gray-700">Total</div>
              <div>
                <CurrencyFormatter amount={order.data.total_price} />
              </div>
            </div>
            <div className="flex justify-between mb-2">
              <Link href={''} className="btn btn-primary text-white">
                View Order Details
              </Link>
              <Link href={route('dashboard')} className="dark:btn dark:bg-gray-700 dark:hover:bg-gray-800 btn bg-gray-200 hover:bg-gray-300">
                Back to Home
              </Link>
            </div>
          </div>
        ))}
      </div>
    </AuthenticatedLayout>
  )
}
