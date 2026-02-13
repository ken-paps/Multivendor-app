import { useState } from 'react'
import { Dialog, DialogBackdrop, DialogPanel, DialogTitle } from '@headlessui/react'
import { XMarkIcon } from '@heroicons/react/24/outline'
import { Link, usePage } from '@inertiajs/react'
import CurrencyFormatter from '../Core/CurrencyFormatter'
import { productRoute } from '@/helpers'

export default function Cart() {
  const { total_price, total_qty, cart_items } = usePage().props
  const [open, setOpen] = useState(false)

  return (
    <div>
      <button onClick={() => setOpen(true)} className="flex items-center gap-1 mr-3 mt-1 font-medium text-gray-500 dark:text-gray-300 text-sm hover:text-gray-600 dark:hover:text-gray-300">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5" stroke="currentColor" className="size-6">
          <path strokeLinecap="round" strokeLinejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
        </svg>
        <span className="text-indigo-500 hover:text-indigo-600">
          <span className="inline-flex items-center -ml-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">{total_qty}</span>
        </span>
      </button>

      <Dialog open={open} onClose={setOpen} className="relative z-10">
        <DialogBackdrop transition className="fixed inset-0 bg-gray-500/75 transition-opacity duration-500 ease-in-out data-closed:opacity-0" />

        <div className="fixed inset-0 overflow-hidden">
          <div className="absolute inset-0 overflow-hidden">
            <div className="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
              <DialogPanel transition className="pointer-events-auto w-screen max-w-md transform transition duration-500 ease-in-out data-closed:translate-x-full sm:duration-700">
                <div className="flex h-full flex-col overflow-y-auto dark:bg-gray-800 bg-white shadow-xl">
                  <div className="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
                    <div className="flex items-start justify-between">
                      <DialogTitle className="text-lg font-medium dark:text-gray-100 text-gray-900">Shopping cart</DialogTitle>
                      <div className="ml-3 flex h-7 items-center">
                        <button type="button" onClick={() => setOpen(false)} className="relative -m-2 p-2 dark:text-gray-300 dark:hover:text-gray-200 text-gray-400 hover:text-gray-500">
                          <span className="absolute -inset-0.5" />
                          <span className="sr-only">Close panel</span>
                          <XMarkIcon aria-hidden="true" className="size-6" />
                        </button>
                      </div>
                    </div>

                    <div className="mt-8">
                      <div className="flow-root">
                        <ul role="list" className="-my-6 divide-y dark:divide-gray-400 divide-gray-200">
                          {cart_items.length === 0 && <div className="dark:text-gray-300 text-gray-800">You don't have any cart items!</div>}
                          {cart_items.map((item) => (
                            <li className="flex py-6" key={item.id}>
                              <Link href={productRoute(item)} className="size-24 shrink-0 overflow-hidden rounded-md border border-gray-200">
                                <img alt={item.title} src={`/${item.images}`} className="size-full object-contain bg-white" />
                              </Link>

                              <div className="ml-4 flex flex-1 flex-col">
                                <div>
                                  <div className="flex justify-between text-base font-medium dark:text-gray-100 text-gray-900">
                                    <h3>
                                      <Link href={productRoute(item)}>{item.title}</Link>
                                    </h3>
                                  </div>
                                </div>
                                <div className="flex flex-1 items-end justify-between text-sm">
                                  <p className="dark:text-gray-300 text-gray-500">Quantity: {item.quantity}</p>
                                  <p className="ml-4">
                                    <CurrencyFormatter amount={item.price} />
                                  </p>
                                </div>
                              </div>
                            </li>
                          ))}
                        </ul>
                      </div>
                    </div>
                  </div>

                  <div className="border-t dark:border-gray-400 border-gray-300 px-4 py-6 sm:px-6">
                    <div className="flex justify-between text-base font-medium dark:text-gray-100 text-gray-900">
                      <p>Subtotal</p>
                      <p>
                        <CurrencyFormatter amount={total_price} />
                      </p>
                    </div>
                    <div className="mt-6">
                      <Link href={route('cart.index')} className="flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-xs hover:bg-indigo-700">
                        View cart
                      </Link>
                    </div>
                    <div className="mt-6 flex justify-center text-center text-sm text-gray-500">
                      <p>
                        <span className="dark:text-gray-300">or</span>{' '}
                        <Link href={route('home')} onClick={() => setOpen(false)} className="font-medium dark:text-indigo-400 text-indigo-600 hover:text-indigo-500">
                          Continue Shopping
                          <span aria-hidden="true">&rarr;</span>
                        </Link>
                      </p>
                    </div>
                  </div>
                </div>
              </DialogPanel>
            </div>
          </div>
        </div>
      </Dialog>
    </div>
  )
}
