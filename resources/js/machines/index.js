import { createMachine, assign } from 'xstate'

export const orderMachine = createMachine({
  id: 'order',
  initial: 'idle',
  context: { items: [], total: 0, tableId: null, customerName: '', notes: '' },
  states: {
    idle: {
      on: {
        ADD_ITEM: {
          actions: assign({
            items: ({ context, event }) => {
              const existing = context.items.find(i => i.menu_item_id === event.item.menu_item_id)
              if (existing) {
                return context.items.map(i =>
                  i.menu_item_id === event.item.menu_item_id
                    ? { ...i, quantity: i.quantity + (event.item.quantity || 1) }
                    : i
                )
              }
              return [...context.items, { ...event.item, quantity: event.item.quantity || 1 }]
            },
            total: ({ context, event }) =>
              context.total + event.item.price * (event.item.quantity || 1),
          }),
        },
        REMOVE_ITEM: {
          actions: assign({
            items: ({ context, event }) =>
              context.items.filter(i => i.menu_item_id !== event.id),
            total: ({ context, event }) => {
              const item = context.items.find(i => i.menu_item_id === event.id)
              return context.total - (item ? item.price * item.quantity : 0)
            },
          }),
        },
        SET_TABLE: { actions: assign({ tableId: ({ event }) => event.id }) },
        SUBMIT: { target: 'submitting' },
      },
    },
    submitting: {
      invoke: {
        src: 'submitOrder',
        onDone: { target: 'success', actions: assign({ items: () => [], total: () => 0 }) },
        onError: { target: 'idle' },
      },
    },
    success: {
      after: { 3000: { target: 'idle' } },
    },
  },
})

export const cartMachine = createMachine({
  id: 'cart',
  initial: 'empty',
  states: {
    empty: {
      on: { ADD_ITEM: { target: 'active', actions: 'addToCart' } },
    },
    active: {
      on: {
        ADD_ITEM: { actions: 'addToCart' },
        REMOVE_ITEM: { actions: 'removeFromCart' },
        UPD_QUANTITY: { actions: 'updateQuantity' },
        CLEAR: { target: 'empty', actions: assign({ items: () => [], total: () => 0 }) },
        SUBMIT: { target: 'submitting' },
      },
    },
    submitting: {
      invoke: { src: 'placeOrder', onDone: 'placed', onError: 'active' },
    },
    placed: {
      after: { 2000: { target: 'empty' } },
    },
  },
  context: { items: [], total: 0 },
})

export const reservationMachine = createMachine({
  id: 'reservation',
  initial: 'idle',
  states: {
    idle: {
      on: { SUBMIT: 'submitting' },
    },
    submitting: {
      invoke: { src: 'createReservation', onDone: 'success', onError: 'idle' },
    },
    success: {
      after: { 5000: 'idle' },
    },
  },
})

export const kitchenDisplayMachine = createMachine({
  id: 'kitchen',
  initial: 'idle',
  states: {
    idle: {
      on: { NEW_ORDER: { actions: 'addToQueue' } },
    },
  },
  context: { queue: [] },
})
