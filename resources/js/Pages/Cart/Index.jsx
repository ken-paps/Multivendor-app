import CartItem from '@/Components/App/CartItem'
import CurrencyFormatter from '@/Components/Core/CurrencyFormatter'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import { CreditCardIcon } from '@heroicons/react/24/outline'
import { Head, Link } from '@inertiajs/react'

export default function Index({ csrf_token, view_cart_items, total_qty, total_price }) {
  return (
    <AuthenticatedLayout>
      <Head title="Your Cart" />

      <div className="container mx-auto p-8 flex flex-col lg:flex-row gap-4">
        <div className="card flex-1 bg-white dark:bg-gray-800 order-2 lg:order-1">
          <div className="card-body">
            <h2 className="text-lg font-semibold">Shopping cart</h2>
            <div className="my-4">
              {Object.keys(view_cart_items).length === 0 && <div className="py-2 text-gray-500 dark:text-gray-300 text-center">You don't have any cart items yet.</div>}
              {Object.values(view_cart_items).map((cart_item) => (
                <div key={cart_item.user.id}>
                  <div className="flex items-center justify-between pb-4 border-b border-gray-300 mb-4">
                    <Link className="underline">{cart_item.user.store_name}</Link>
                    <div>
                      <form action={route('cart.checkout')} method="post">
                        <input type="hidden" name="_token" value={csrf_token} />
                        <input type="hidden" name="vendor_id" value={cart_item.user.id} />
                        <button className="flex gap-2 bg-gray-100 dark:bg-gray-700 px-2 py-1 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-md">
                          <CreditCardIcon className="size-6" />
                          Pay only for this seller
                        </button>
                      </form>
                    </div>
                  </div>
                  {cart_item.items.map((item) => (
                    <CartItem item={item} key={item.id} />
                  ))}
                </div>
              ))}
            </div>
          </div>
        </div>

        <div className="card bg-white dark:bg-gray-800 lg:min-w-[260px] order-1 lg:order-2">
          <div className="card-body">
            <div className="flex mb-2 justify-between items-center">
              <p className='dark:text-gray-200'>Subtotal ({total_qty} items) : &nbsp;</p>
              <CurrencyFormatter amount={total_price} />
            </div>
            <form action={route('cart.checkout')} method="post">
              <input type="hidden" name="_token" value={csrf_token} />
              <button className="flex p-3 mt-4 rounded-full w-full items-center justify-center text-white bg-indigo-600 hover:bg-indigo-700">
                <CreditCardIcon className="size-6" /> &nbsp; Proceed to checkout
              </button>
            </form>
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  )
}
