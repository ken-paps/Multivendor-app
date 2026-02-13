import Carousel from '@/Components/Core/Carousel'
import CurrencyFormatter from '@/Components/Core/CurrencyFormatter'
import { arraysAreEqual } from '@/helpers'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import { Head, router, useForm, usePage } from '@inertiajs/react'
import { useEffect, useMemo, useState } from 'react'

export default function Show({ product, variation_options }) {
  const form = useForm({
    option_ids: {},
    quantity: 1,
    price: null,
  })

  const { url } = usePage()

  const [name, setName] = useState('')

  const [selectedOptions, setSelectedOptions] = useState([])

  const images = useMemo(() => {
    for (let typeId in selectedOptions) {
      const option = selectedOptions[typeId]

      if (option.images.length > 0) return option.images
    }
    return product.data.images
  }, [product, selectedOptions])

  const computedProduct = useMemo(() => {
    const selectedOptionIds = Object.values(selectedOptions)
      .map((op) => op.id)
      .sort()

    for (let variation of product.data.variations) {
      const optionIds = variation.variation_type_option_ids.sort()

      if (arraysAreEqual(selectedOptionIds, optionIds)) {
        return {
          price: variation.price,
          quantity: variation.quantity === null ? Number.MAX_VALUE : variation.quantity,
        }
      }
    }

    return { price: product.data.price, quantity: product.data.quantity }
  }, [product, selectedOptions])

  useEffect(() => {
    for (let type of product.data.variation_types) {
      const selectedOptionId = variation_options[type.id]

      chooseOption(type.id, type.options.find((op) => op.id == selectedOptionId) || type.options[0], false)
    }
  }, [])

  const getOptionIdsMap = (newOptions) => {
    return Object.fromEntries(Object.entries(newOptions).map(([a, b]) => [a, b.id]))
  }

  const chooseOption = (typeId, option, updateRouter = true) => {
    setSelectedOptions((prevSelectedOptions) => {
      const newOptions = { ...prevSelectedOptions, [typeId]: option }

      if (updateRouter) {
        router.get(url, { options: getOptionIdsMap(newOptions) }, { preserveScroll: true, preserveState: true })
      }

      return newOptions
    })
  }

  const onQuantityChange = (e) => {
    form.setData('quantity', parseInt(e.target.value))
  }

  const addToCart = () => {
    form.post(route('cart.store', product.data.id), {
      preserveScroll: true,
      preserveState: true,
      onError: (error) => {
        console.log(error)
      },
    })
  }

  const renderProductVariationTypes = () => {
    return product.data.variation_types.map((type, i) => (
      <div key={type.id}>
        {type.type === 'Image' && (
          <>
            <p className="mb-2">{type.name}</p>
            <div className="flex gap-3 mb-5 items-center">
              {type.options.map((option) => (
                <div onClick={() => chooseOption(type.id, option, setName(option.name))} key={option.id}>
                  {option.images && <img src={`/${option.images[0]}`} className={'w-20 h-20 object-contain border rounded-md bg-white ' + (selectedOptions[type.id]?.id === option.id ? 'outline outline-4 outline-primary rounded' : '')} />}
                </div>
              ))}
            </div>
          </>
        )}
        {type.type === 'Radio' && (
          <>
            <p className="mb-2">{type.name}</p>
            <div className="flex mb-8 gap-3">
              {type.options.map((option) => (
                <label key={option.id} className="group relative w-20 flex items-center justify-center rounded-md border border-gray-300 bg-white p-3 has-[:checked]:border-indigo-600 has-[:disabled]:border-gray-400 has-[:checked]:bg-indigo-600 has-[:disabled]:bg-gray-200 has-[:disabled]:opacity-25 has-[:focus-visible]:outline has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-indigo-600">
                  <input onChange={() => chooseOption(type.id, option)} key={option.id} value={option.id} type="radio" checked={selectedOptions[type.id]?.id === option.id} name={'variation_type_' + type.id} className="absolute inset-0 -z-10 appearance-none focus:outline focus:outline-0 disabled:cursor-not-allowed" aria-label={option.name} />
                  <span className="text-sm font-medium text-gray-900 group-has-[:checked]:text-white">{option.name}</span>
                </label>
              ))}
            </div>
          </>
        )}
      </div>
    ))
  }
  const renderAddToCartButton = () => {
    return (
      <div className="mb-8 flex gap-4">
        <select value={form.data.quantity} onChange={onQuantityChange} className="select rounded-lg text-gray-900 select-bordered w-full">
          {Array.from({ length: Math.min(10, computedProduct.quantity) }).map((el, i) => (
            <option value={i + 1} key={i + 1} className="text-black">
              Quantity: {i + 1}
            </option>
          ))}
        </select>
        <button onClick={addToCart} className="rounded-md text-white bg-indigo-600 w-[50%] hover:bg-indigo-700 text-sm">
          Add to cart
        </button>
      </div>
    )
  }

  useEffect(() => {
    const idsMap = Object.fromEntries(Object.entries(selectedOptions).map(([typeId, option]) => [typeId, option.id]))

    form.setData('option_ids', idsMap)
  }, [selectedOptions])

  return (
    <AuthenticatedLayout>
      <Head title={product.data.title} />

      <div className="container mx-auto p-8">
        <div className="grid gap-8 grid-cols-1 lg:grid-cols-12">
          <div className="col-span-7">
            <Carousel images={images} />
          </div>
          <div className="col-span-5">
            <h1 className="text-2xl mb-8">{product.data.title}</h1>

            <div className="text-3xl font-semibold mb-4">
              <CurrencyFormatter amount={computedProduct.price} />
            </div>

            {renderProductVariationTypes()}
            {computedProduct.quantity != undefined && computedProduct.quantity < 10 && (
              <div className="text-red-500 mb-4 -mt-4">
                <span>Only {computedProduct.quantity} left</span>
              </div>
            )}

            {renderAddToCartButton()}
            <b className="text-xl">About the item</b>
            <div className="prose prose-sm" dangerouslySetInnerHTML={{ __html: product.data.description }} />
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  )
}
