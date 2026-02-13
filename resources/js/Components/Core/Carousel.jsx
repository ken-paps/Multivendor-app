import { useEffect, useState } from 'react'

export default function Carousel({ images }) {
  const [activeImage, setActiveImage] = useState(null)

  useEffect(() => {
    setActiveImage(images[0])
  }, [images])

  return (
    <div className="flex items-start gap-8">
      <div className="flex flex-col items-center gap-5 py-2">
        {images.map((image, i) => (
          <button onClick={() => setActiveImage(image)} key={i} className={'rounded border ' + (activeImage === image ? 'outline outline-2 outline-indigo-600' : 'hover:outline rounded outline-2 outline-indigo-600')}>
            <img src={`/${image}`} className="w-16 aspect-square rounded object-contain bg-white" />
          </button>
        ))}
      </div>
      <div className="carousel w-full">
        <div className="carousel-item w-full">
          <img src={`/${activeImage}`} className="aspect-square w-full border bg-white object-contain sm:col-span-4 lg:col-span-5" />
        </div>
      </div>
    </div>
  )
}
