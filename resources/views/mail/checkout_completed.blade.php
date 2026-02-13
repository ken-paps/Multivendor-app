<x-mail::message>
<h1 style="text-align: center; font-size: 24px">Payment was completed successfully</h1>

@foreach ($orders as $order)
<x-mail::table>
  <table>
    <tbody>
      <tr>
        <td>Seller</td>
        <td>
          <a href="{{ url('/') }}">{{ $order->vendor_user->vendor->store_name }}</a>
        </td>
      </tr>
      <tr>
        <td>Order #</td>
        <td>#{{ $order->id }}</td>
      </tr>
      <tr>
        <td>Items</td>
        <td>{{ $order->order_items->count() }}</td>
      </tr>
      <tr>
        <td>Total</td>
        <td>{{ \Illuminate\Support\Number::currency($order->total_price) }}</td>
      </tr>
    </tbody>
  </table>
</x-mail::table>

<x-mail::table>
  <table>
    <thead>
      <tr>
        <th>Item</th>
        <th>Quantity</th>
        <th>Price</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($order->order_items as $order_item)
        <tr>
          <td>
            <table>
              <tbody>
                <tr>
                  <td padding="5" style="padding: 5px">
                    <img src="{{ $order_item->product->images }}" style="min-width: 60px; max-width: 60px">
                  </td>
                  <td style="font-size: 13px; padding: 5px">
                    {{ $order_item->product->title }}
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
          <td>{{ $order_item->quantity }}</td>
          <td>{{ \Illuminate\Support\Number::currency($order_item->price) }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</x-mail::table>

<x-mail::button :url="$order->id">
  View order details
</x-mail::button>
@endforeach

<x-mail::subcopy>
  Lorem ipsum dolor, sit amet consectetur adipisicing elit. Maiores molestiae fuga suscipit ea minima ullam quisquam
  totam dolor obcaecati? Hic ex et dolorum illo corrupti officiis voluptas cupiditate a ipsa!
</x-mail::subcopy>

<x-mail::panel>
  Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur, ex id expedita sit aliquid amet quaerat officia
  velit aspernatur rerum enim, porro laboriosam molestiae voluptatibus natus sint cumque, rem quo?
</x-mail::panel>

Thanks, <br>
{{ config('app.name') }}

</x-mail::message>
