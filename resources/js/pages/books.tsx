import { Head } from "@inertiajs/react";

interface Book {
    id: number;
    title: string;
    price: number;
    stock: number;
    description: string;
}

interface Props {
    books: Book[];
}

export default function Books({ books }: Props) {
    const formatPrice = (price: number) =>
        new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            minimumFractionDigits: 0,
        }).format(price);

    return (
        <>
            <Head title="Books" />
            <div className="max-w-4xl mx-auto py-10 px-4">
                <h1 className="text-2xl font-bold mb-6">Daftar Buku</h1>

                <table className="w-full text-sm border-collapse">
                    <thead>
                        <tr className="border-b text-left text-gray-500">
                            <th className="pb-3 pr-4">#</th>
                            <th className="pb-3 pr-4">Judul</th>
                            <th className="pb-3 pr-4">Deskripsi</th>
                            <th className="pb-3 pr-4">Harga</th>
                            <th className="pb-3">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        {books.map((book) => (
                            <tr key={book.id} className="border-b last:border-0">
                                <td className="py-3 pr-4 text-gray-400">{book.id}</td>
                                <td className="py-3 pr-4 font-medium">{book.title}</td>
                                <td className="py-3 pr-4 text-gray-500 max-w-xs">
                                    <p className="line-clamp-2">{book.description}</p>
                                </td>
                                <td className="py-3 pr-4 whitespace-nowrap">{formatPrice(book.price)}</td>
                                <td className="py-3">{book.stock}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </>
    );
}